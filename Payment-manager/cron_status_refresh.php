<?php
require_once __DIR__ . "/vendor/autoload.php";

date_default_timezone_set('Asia/Karachi');

$keysPath          = __DIR__ . "/storage/paymentkeys.json";
$paymentsJsonPath  = __DIR__ . "/storage/payments.json";
$allowedUrlsPath   = __DIR__ . "/storage/allowed_urls.json";

if (!file_exists($keysPath)) {
    http_response_code(500);
    exit;
}

$keys = json_decode(file_get_contents($keysPath), true);
$stripeSecretKey = $keys['stripe']['secret_key'] ?? null;
$webhookSecret   = $keys['webhook']['webhook_secret'] ?? null;

if (!$stripeSecretKey || !$webhookSecret) {
    http_response_code(500);
    exit;
}

\Stripe\Stripe::setApiKey($stripeSecretKey);

// ---------------- ALLOWED URLS ----------------
function loadAllowedUrls($path) {
    if (!file_exists($path)) return [];
    return json_decode(file_get_contents($path), true) ?: [];
}

function isUrlAllowed($url) {
    global $allowedUrlsPath;
    if (!$url) return false;
    $allowedUrls = loadAllowedUrls($allowedUrlsPath);
    foreach ($allowedUrls as $prefix) {
        if (strpos($url, $prefix) === 0) return true;
    }
    return false;
}

// ---------------- Helper Functions ----------------
function loadJson($path) {
    if (!file_exists($path)) return [];
    return json_decode(file_get_contents($path), true) ?: [];
}

function saveJson($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

/**
 * Always fetch PI with expand so charges[].created is present.
 */
function getExpandedPI($piId) {
    try {
        return \Stripe\PaymentIntent::retrieve([
            'id'     => $piId,
            'expand' => ['charges']
        ]);
    } catch (\Exception $e) {
        // Fallback without expand (should rarely happen)
        return \Stripe\PaymentIntent::retrieve($piId);
    }
}

/**
 * Single time field logic:
 * - If succeeded and charge exists -> use charge.created (true success time)
 * - Else if webhook eventCreated provided -> use that
 * - Else fallback PI created
 */
function formatPaymentRecord($pi, $customer_name, $customer_email, $success_url = '', $cancel_url = '', $failure_message = '', $eventCreated = null) {
    $finalTime = $pi->created; // default

    if ($pi->status === 'succeeded'
        && isset($pi->charges)
        && !empty($pi->charges->data)
        && !empty($pi->charges->data[0]->created)) {
        $finalTime = $pi->charges->data[0]->created;
    } elseif ($eventCreated) {
        $finalTime = $eventCreated;
    }

    return [
        "id"              => $pi->id,
        "customer_name"   => $customer_name,
        "customer_email"  => $customer_email,
        "amount"          => $pi->amount,
        "amount_float"    => $pi->amount / 100,
        "currency"        => strtoupper($pi->currency),
        "status"          => $pi->status,
        "created"         => $finalTime,
        "created_human"   => date("jS \\of F Y h:i:s A l", $finalTime),
        "success_url"     => $success_url,
        "cancel_url"      => $cancel_url,
        "failure_message" => $failure_message
    ];
}

// ---------------- Webhook Endpoint ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_STRIPE_SIGNATURE'])) {
    $payload    = @file_get_contents('php://input');
    $sigHeader  = $_SERVER['HTTP_STRIPE_SIGNATURE'];

    try {
        $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
    } catch (\UnexpectedValueException $e) {
        http_response_code(400);
        echo json_encode(["status"=>"error","reason"=>"Invalid payload"]);
        exit;
    } catch (\Stripe\Exception\SignatureVerificationException $e) {
        http_response_code(400);
        echo json_encode(["status"=>"error","reason"=>"Invalid signature"]);
        exit;
    }

    $payments = loadJson($paymentsJsonPath);

    // ---------------- Handle Checkout Session (any) ----------------
    if (strpos($event->type, 'checkout.session.') === 0) {
        $session = $event->data->object;

        $piId       = $session->payment_intent ?? null;
        $successUrl = $session->success_url ?? '';
        $cancelUrl  = $session->cancel_url ?? '';

        // Must have success_url + must be allowed
        if (!$successUrl || !isUrlAllowed($successUrl)) {
            http_response_code(200);
            echo json_encode(["status"=>"ignored","reason"=>"No valid allowed URL in checkout session"]);
            exit;
        }

        if ($piId) {
            $found = false;
            foreach ($payments as &$txn) {
                if ($txn['id'] === $piId) {
                    $txn['success_url'] = $successUrl;
                    $txn['cancel_url']  = $cancelUrl;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                array_unshift($payments, [
                    "id"          => $piId,
                    "success_url" => $successUrl,
                    "cancel_url"  => $cancelUrl,
                    "status"      => "pending"
                ]);
            }
            saveJson($paymentsJsonPath, $payments);
        }
    }

    // ---------------- Handle Checkout Session Completed ----------------
    if ($event->type === 'checkout.session.completed') {
        $session = $event->data->object;
        $pi = getExpandedPI($session->payment_intent); // EXPANDED

        // Customer details resolution
        $customer_name  = $session->customer_details->name  ?? '';
        $customer_email = $session->customer_details->email ?? '';

        if ((!$customer_name || !$customer_email) && $pi->payment_method) {
            $paymentMethod = \Stripe\PaymentMethod::retrieve($pi->payment_method);
            if (!empty($paymentMethod->billing_details)) {
                $customer_name  = $paymentMethod->billing_details->name  ?? $customer_name;
                $customer_email = $paymentMethod->billing_details->email ?? $customer_email;
            }
        }
        if ((!$customer_name || !$customer_email) && $session->customer) {
            $customer = \Stripe\Customer::retrieve($session->customer);
            $customer_name  = $customer->name  ?? $customer_name;
            $customer_email = $customer->email ?? $customer_email;
        }

        $sourceUrl = $session->success_url ?? '';
        if (!$sourceUrl || !isUrlAllowed($sourceUrl)) {
            http_response_code(200);
            echo json_encode(["status"=>"ignored","reason"=>"No valid allowed URL in checkout session.completed"]);
            exit;
        }

        $newRecord = formatPaymentRecord(
            $pi,
            $customer_name,
            $customer_email,
            $sourceUrl,
            $session->cancel_url ?? '',
            '',                // failure_message
            $event->created    // event time
        );

        $found = false;
        foreach ($payments as &$txn) {
            if ($txn['id'] === $pi->id) {
                // if succeeded, force overwrite; else only if not already succeeded
                if ($pi->status === 'succeeded' || ($txn['status'] ?? '') !== 'succeeded') {
                    $txn = $newRecord;
                }
                $found = true;
                break;
            }
        }
        if (!$found) array_unshift($payments, $newRecord);

        saveJson($paymentsJsonPath, $payments);
    }

    // ---------------- Handle PaymentIntent Events ----------------
    if (strpos($event->type, 'payment_intent.') === 0) {
        // Re-fetch with expand to ensure charges[].created is present
        $pi = getExpandedPI($event->data->object->id);

        // Resolve customer details
        $customer_name  = '';
        $customer_email = '';

        if ($pi->payment_method) {
            $paymentMethod = \Stripe\PaymentMethod::retrieve($pi->payment_method);
            if (!empty($paymentMethod->billing_details)) {
                $customer_name  = $paymentMethod->billing_details->name  ?? '';
                $customer_email = $paymentMethod->billing_details->email ?? '';
            }
        }
        if (!$customer_name && !empty($pi->last_payment_error->payment_method->billing_details)) {
            $billing = $pi->last_payment_error->payment_method->billing_details;
            $customer_name  = $billing->name  ?? '';
            $customer_email = $billing->email ?? '';
        }

        $failure_message = $pi->last_payment_error->message ?? '';

        // Load stored session info
        $storedUrl    = '';
        $storedCancel = '';
        $storedName   = '';
        $storedEmail  = '';
        foreach ($payments as $txn) {
            if ($txn['id'] === $pi->id) {
                $storedUrl    = $txn['success_url'] ?? '';
                $storedCancel = $txn['cancel_url'] ?? '';
                $storedName   = $txn['customer_name'] ?? '';
                $storedEmail  = $txn['customer_email'] ?? '';
                break;
            }
        }

        if (!$customer_name)  $customer_name  = $storedName;
        if (!$customer_email) $customer_email = $storedEmail;

        // If still no URL, fetch related checkout.session
        if (!$storedUrl) {
            $sessions = \Stripe\Checkout\Session::all([
                'payment_intent' => $pi->id,
                'limit' => 1
            ]);
            if (!empty($sessions->data)) {
                $storedUrl    = $sessions->data[0]->success_url ?? '';
                $storedCancel = $sessions->data[0]->cancel_url ?? '';
            }
        }

        // Skip if no valid URL
        if (!$storedUrl || !isUrlAllowed($storedUrl)) {
            http_response_code(200);
            echo json_encode(["status"=>"ignored","reason"=>"No valid allowed URL for payment_intent"]);
            exit;
        }

        $newRecord = formatPaymentRecord(
            $pi,
            $customer_name,
            $customer_email,
            $storedUrl,
            $storedCancel,
            $failure_message,
            $event->created
        );

        $found = false;
        foreach ($payments as &$txn) {
            if ($txn['id'] === $pi->id) {
                // If succeeded now -> always overwrite
                if ($pi->status === 'succeeded') {
                    $txn = $newRecord;
                } else {
                    // Only overwrite if previous wasn't succeeded
                    if (($txn['status'] ?? '') !== 'succeeded') {
                        $txn = $newRecord;
                    }
                }
                $found = true;
                break;
            }
        }
        if (!$found) array_unshift($payments, $newRecord);

        saveJson($paymentsJsonPath, $payments);
    }

    // ✅ Final Success Response
    http_response_code(200);
    echo json_encode(["status"=>"success","received"=>true]);
    exit;
}
?>
