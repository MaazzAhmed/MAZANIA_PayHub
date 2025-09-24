<?php

// define('DISABLE_EXEC', true);



require_once('global.php');

// require_once('auth.php');



$keysPath = __DIR__ . '/storage/paymentkeys.json';

$paymentsJsonPath = __DIR__ . '/storage/payments.json'; // Added JSON storage path

$syncStatusPath = __DIR__ . '/storage/sync_status.json'; // Added sync status tracking

$allowedUrlsPath = __DIR__ . '/storage/allowed_urls.json'; // Added allowed URLs configuration



error_reporting(E_ALL);

ini_set('display_errors', 1);



if (isset($_GET['key'])) {

    $providedKey = $_GET['key'];

    // You can add key validation here if needed

    // For now, we'll just accept any key to avoid 500 errors

}



// Check if file exists

if (!file_exists($keysPath)) {

    die("Key file not found!");
}



// Decode JSON file

$keysJson = file_get_contents($keysPath);

$keys = json_decode($keysJson, true);



// Get the Stripe secret key

$stripeSecretKey = $keys['stripe']['secret_key'] ?? null;



if (!$stripeSecretKey) {

    die("Stripe key missing!");
}



try {

    if (file_exists('vendor/autoload.php')) {

        require_once 'vendor/autoload.php';

        \Stripe\Stripe::setApiKey($stripeSecretKey);
    }
} catch (Exception $e) {

    // Continue without Stripe library for JSON operations

    error_log("Stripe library not available: " . $e->getMessage());
}



function loadAllowedUrls()

{

    global $allowedUrlsPath;



    if (!file_exists($allowedUrlsPath)) {

        // Create default allowed URLs file if it doesn't exist

        $defaultUrls = [

            'https://mastermindsenterprises.com/BD-N/stp-version-2',

            'https://mastermindsenterprises.com/stripe-version-2'

        ];

        saveAllowedUrls($defaultUrls);

        return $defaultUrls;
    }



    $jsonData = file_get_contents($allowedUrlsPath);

    $urls = json_decode($jsonData, true);



    return is_array($urls) ? $urls : [];
}



function saveAllowedUrls($urls)

{

    global $allowedUrlsPath;



    // Ensure storage directory exists

    $storageDir = dirname($allowedUrlsPath);

    if (!is_dir($storageDir)) {

        mkdir($storageDir, 0755, true);
    }



    file_put_contents($allowedUrlsPath, json_encode($urls, JSON_PRETTY_PRINT));
}



function isTransactionAllowed($paymentIntentId)

{

    $allowedUrls = loadAllowedUrls();



    if (empty($allowedUrls)) {

        return true; // If no allowed URLs configured, allow all transactions

    }



    try {

        $sessions = fetchStripeData('checkout/sessions', ['payment_intent' => $paymentIntentId]);



        if (!isset($sessions['data']) || empty($sessions['data'])) {

            $events = fetchStripeData('events', ['type' => 'checkout.session.*']);

            $foundUrls = false;

            $successUrl = '';

            $cancelUrl = '';



            if (isset($events['data'])) {

                foreach ($events['data'] as $event) {

                    if (
                        isset($event['data']['object']['payment_intent']) &&

                        $event['data']['object']['payment_intent'] === $paymentIntentId
                    ) {

                        $eventData = $event['data']['object'];

                        if (!empty($eventData['success_url']) || !empty($eventData['cancel_url'])) {

                            $foundUrls = true;

                            $successUrl = $eventData['success_url'] ?? '';

                            $cancelUrl = $eventData['cancel_url'] ?? '';

                            break;
                        }
                    }
                }
            }



            if (!$foundUrls) {

                // error_log("Transaction {$paymentIntentId} rejected - No URLs found in checkout session or events");

                return false;
            }
        } else {

            $session = $sessions['data'][0];

            $successUrl = $session['success_url'] ?? '';

            $cancelUrl = $session['cancel_url'] ?? '';



            if (empty($successUrl) && empty($cancelUrl)) {

                error_log("Transaction {$paymentIntentId} rejected - No success_url or cancel_url found");

                return false;
            }
        }



        foreach ($allowedUrls as $allowedUrl) {

            if (!empty($successUrl) && strpos($successUrl, $allowedUrl) !== false) {

                return true;
            }

            if (!empty($cancelUrl) && strpos($cancelUrl, $allowedUrl) !== false) {

                return true;
            }
        }



        // If URLs exist but don't match, reject this transaction

        error_log("Transaction {$paymentIntentId} rejected - URLs exist but don't match allowed URLs");

        return false;
    } catch (Exception $e) {

        error_log("Error checking transaction URLs for {$paymentIntentId}: " . $e->getMessage());

        return false; // On error, reject transaction to be safe

    }
}



function loadPaymentsFromJson($forceReload = false)

{

    global $paymentsJsonPath;

    static $cachedPayments = null;

    static $lastModified = null;



    if (!file_exists($paymentsJsonPath)) {

        return [];
    }



    $currentModified = filemtime($paymentsJsonPath);



    // Return cached data if available and file hasn't changed

    if (!$forceReload && $cachedPayments !== null && $lastModified === $currentModified) {

        return $cachedPayments;
    }



    // Load fresh data from file

    $jsonData = file_get_contents($paymentsJsonPath);

    $cachedPayments = json_decode($jsonData, true) ?: [];

    $lastModified = $currentModified;



    return $cachedPayments;
}



function savePaymentsToJson($payments)

{

    global $paymentsJsonPath;

    // Ensure storage directory exists

    $storageDir = dirname($paymentsJsonPath);

    if (!is_dir($storageDir)) {

        mkdir($storageDir, 0755, true);
    }

    file_put_contents($paymentsJsonPath, json_encode($payments, JSON_PRETTY_PRINT));



    loadPaymentsFromJson(true);
}



function getSyncStatus()

{

    global $syncStatusPath;

    if (!file_exists($syncStatusPath)) {

        return ['status' => 'idle', 'last_sync' => 0, 'total_records' => 0];
    }

    $data = file_get_contents($syncStatusPath);

    return json_decode($data, true) ?: ['status' => 'idle', 'last_sync' => 0, 'total_records' => 0];
}



function setSyncStatus($status, $totalRecords = null, $errorMessage = null)

{

    global $syncStatusPath;

    $storageDir = dirname($syncStatusPath);

    if (!is_dir($storageDir)) {

        mkdir($storageDir, 0755, true);
    }



    $currentStatus = getSyncStatus();

    $newStatus = [

        'status' => $status,

        'last_sync' => ($status === 'completed') ? time() : $currentStatus['last_sync'],

        'total_records' => $totalRecords !== null ? $totalRecords : $currentStatus['total_records']

    ];



    // agar error hai to extra field bhi store karo

    if ($status === 'error' && $errorMessage) {

        $newStatus['error_message'] = $errorMessage;

        $newStatus['last_sync'] = $currentStatus['last_sync']; // error pe last_sync update na ho

    }



    file_put_contents($syncStatusPath, json_encode($newStatus, JSON_PRETTY_PRINT));
}



function getLastPaymentId()

{

    $payments = loadPaymentsFromJson();

    if (empty($payments)) {

        return null;
    }

    // Get the most recent payment ID (first in array since they're sorted by created desc)

    return $payments[0]['id'];
}



function startBackgroundSync()

{

    // Check if sync is already running

    $status = getSyncStatus();

    if ($status['status'] === 'running') {

        return false; // Already running

    }



    // setSyncStatus('running');



    error_log("Starting background sync...");



    // Try background process first

    if (function_exists('exec') && !defined('DISABLE_EXEC')) {

        $phpPath = PHP_BINARY ?: 'php';

        $scriptPath = __FILE__;

        $command = "$phpPath -f \"$scriptPath\" background_sync=1 > /dev/null 2>&1 &";

        exec($command, $output, $returnVar);



        // Give it a moment to start

        sleep(1);



        // Check if it actually started

        $newStatus = getSyncStatus();

        if ($newStatus['status'] === 'running' && $newStatus !== $status) {

            error_log("Background process started successfully");

            return true; // Background process started successfully

        }
    }



    // Fallback: run sync immediately but with chunked processing

    error_log("Falling back to immediate sync");

    return runImmediateSync();
}



function autoBackgroundStatusRefresh()

{

    $lastRunFile = __DIR__ . "/storage/last_status_refresh.txt";



    $lastRun = file_exists($lastRunFile) ? (int)file_get_contents($lastRunFile) : 0;

    $now = time();



    if ($now - $lastRun > 60) { // 5 minutes

        file_put_contents($lastRunFile, $now);



        // Run refresh in background

        $cmd = PHP_BINARY . " " . __DIR__ . "/status_refresh.php > /dev/null 2>&1 &";

        exec($cmd);
    }
}



function runImmediateSync()

{

    try {

        set_time_limit(60); // 1 minute max for immediate sync

        ignore_user_abort(true);



        $result = syncInChunks(5); // Start with 5 batches (500 records)



        if ($result > 0) {

            setSyncStatus('completed', $result);

            return $result;
        } else {

            setSyncStatus('error');

            return false;
        }
    } catch (Exception $e) {

        setSyncStatus('error');

        error_log("Immediate sync error: " . $e->getMessage());

        return false;
    }
}



function syncInChunks($maxBatches = 5)

{

    try {

        global $stripeSecretKey;



        if (!$stripeSecretKey) {

            error_log("No Stripe secret key available");

            return false;
        }



        $allPayments = [];

        $hasMore = true;

        $startingAfter = null;

        $batchCount = 0;



        error_log("Starting sync in chunks, max batches: $maxBatches");



        while ($hasMore && $batchCount < $maxBatches) {

            $params = [

                'limit' => 100,

                'expand[]' => 'data.customer'

            ];



            if ($startingAfter) {

                $params['starting_after'] = $startingAfter;
            }



            error_log("Fetching batch " . ($batchCount + 1) . " from Stripe...");

            $paymentsData = fetchStripeData('payment_intents', $params);



            if (isset($paymentsData['error'])) {

                error_log("Stripe API error: " . json_encode($paymentsData['error']));

                setSyncStatus('error');

                return false;
            }



            if (!isset($paymentsData['data'])) {

                error_log("No data field in Stripe response: " . json_encode($paymentsData));

                setSyncStatus('error');

                return false;
            }



            if (empty($paymentsData['data'])) {

                error_log("Empty data array from Stripe - no more records");

                break;
            }



            error_log("Processing " . count($paymentsData['data']) . " payments from batch " . ($batchCount + 1));



            foreach ($paymentsData['data'] as $p) {

                if (!isTransactionAllowed($p['id'])) {

                    // error_log("Skipping transaction {$p['id']} - URLs don't match allowed URLs");

                    continue; // Skip this transaction

                }



                $payment = processPayment($p);



                // If customer info is missing, try to get from checkout session

                if ($payment['customer_email'] == '-' || $payment['customer_name'] == '-') {

                    $payment = getCustomerFromCheckoutSession($payment);
                }



                $allPayments[] = $payment;
            }



            $hasMore = $paymentsData['has_more'] ?? false;

            $startingAfter = end($paymentsData['data'])['id'] ?? null;

            $batchCount++;



            // Update progress after each batch

            // setSyncStatus('running', count($allPayments));

            setSyncStatus('progress', count($allPayments));



            error_log("Synced " . count($allPayments) . " payments so far...");
        }



        if (!empty($allPayments)) {

            // Sort by created timestamp (newest first)

            usort($allPayments, function ($a, $b) {

                return $b['created'] - $a['created'];
            });



            savePaymentsToJson($allPayments);

            error_log("Saved " . count($allPayments) . " payments to JSON file");
        }



        return count($allPayments);
    } catch (Exception $e) {

        error_log("Sync in chunks error: " . $e->getMessage());

        setSyncStatus('error');

        return false;
    }
}



function runBackgroundSync()

{

    try {

        set_time_limit(60); // 5 minutes max

        ignore_user_abort(true);



        $result = fullInitialSync();

        setSyncStatus('completed', $result);

        return $result;
    } catch (Exception $e) {

        setSyncStatus('error');

        error_log("Background sync error: " . $e->getMessage());

        return false;
    }
}



function fullInitialSync()

{

    try {

        $allPayments = [];

        $hasMore = true;

        $startingAfter = null;

        $batchCount = 0;

        $maxBatches = 100; // 200 * 100 = 20k records max



        error_log("Starting full initial sync...");



        while ($hasMore && $batchCount < $maxBatches) {

            $params = [

                'limit' => 100,

                'expand[]' => 'data.customer'

            ];



            if ($startingAfter) {

                $params['starting_after'] = $startingAfter;
            }



            $paymentsData = fetchStripeData('payment_intents', $params);



            if (!isset($paymentsData['data']) || empty($paymentsData['data'])) {

                error_log("No more data from Stripe at batch $batchCount");

                break;
            }



            foreach ($paymentsData['data'] as $p) {

                if (!isTransactionAllowed($p['id'])) {

                    // error_log("Skipping transaction {$p['id']} - URLs don't match allowed URLs");

                    continue; // Skip this transaction

                }



                $payment = processPayment($p);



                if ($payment['customer_email'] == '-' || $payment['customer_name'] == '-') {

                    $payment = getCustomerFromCheckoutSession($payment);
                }



                $allPayments[] = $payment;
            }



            $hasMore = $paymentsData['has_more'] ?? false;

            $startingAfter = end($paymentsData['data'])['id'] ?? null;

            $batchCount++;



            // Save progress every 10 batches

            if ($batchCount % 10 == 0) {

                usort($allPayments, function ($a, $b) {

                    return $b['created'] - $a['created'];
                });

                savePaymentsToJson($allPayments);

                // setSyncStatus('running', count($allPayments));

                setSyncStatus('progress', count($allPayments));



                error_log("Full sync progress: " . count($allPayments) . " payments");
            }
        }



        // Final sort and save

        usort($allPayments, function ($a, $b) {

            return $b['created'] - $a['created'];
        });



        savePaymentsToJson($allPayments);

        error_log("Full sync completed: " . count($allPayments) . " total payments");

        return count($allPayments);
    } catch (Exception $e) {

        error_log("Full sync error: " . $e->getMessage());

        return false;
    }
}



function syncNewPayments()

{

    try {

        set_time_limit(50);



        $existingPayments = loadPaymentsFromJson();

        $latestSavedTime = 0;



        if (!empty($existingPayments)) {

            // sabse recent ka created timestamp save karo

            $latestSavedTime = $existingPayments[0]['created'];
        }



        // Stripe se fresh top 50 records lao (newest first)

        $params = [

            'limit' => 50,

            'expand[]' => 'data.customer'

        ];

        $newPaymentsData = fetchStripeData('payment_intents', $params);



        if (!isset($newPaymentsData['data']) || empty($newPaymentsData['data'])) {

            return 0;
        }



        $newPayments = [];

        foreach ($newPaymentsData['data'] as $p) {

            if (!isTransactionAllowed($p['id'])) {

                // error_log("Skipping transaction {$p['id']} - URLs don't match allowed URLs");

                continue; // Skip this transaction

            }



            $payment = processPayment($p);



            if ($payment['customer_email'] == '-' || $payment['customer_name'] == '-') {

                $payment = getCustomerFromCheckoutSession($payment);
            }



            // sirf wahi add karo jo latestSavedTime se new ho

            if ($payment['created'] > $latestSavedTime) {

                $newPayments[] = $payment;
            }
        }



        if (!empty($newPayments)) {

            // naye records ko top par lagao

            $allPayments = array_merge($newPayments, $existingPayments);



            // duplicate remove

            $uniquePayments = [];

            foreach ($allPayments as $p) {

                $uniquePayments[$p['id']] = $p;
            }



            // sort descending

            usort($uniquePayments, function ($a, $b) {

                return $b['created'] - $a['created'];
            });



            savePaymentsToJson(array_values($uniquePayments));
        }



        return count($newPayments);
    } catch (Exception $e) {

        error_log("Sync error: " . $e->getMessage());

        return false;
    }
}



function getAllPaymentsFromJson($startingAfter = null, $perPage = 10, $endingBefore = null)

{

    $allPayments = loadPaymentsFromJson(); // Uses memory cache



    if (empty($allPayments)) {

        return ['payments' => [], 'has_more' => false, 'last_id' => null];
    }



    $startIndex = 0;

    // Agar previous button se aya hai (ending_before)

    if ($endingBefore) {

        foreach ($allPayments as $index => $payment) {

            if ($payment['id'] === $endingBefore) {

                $startIndex = max(0, $index - $perPage);

                break;
            }
        }
    }

    // Find starting position if startingAfter is provided

    if ($startingAfter) {

        foreach ($allPayments as $index => $payment) {

            if ($payment['id'] === $startingAfter) {

                $startIndex = $index + 1;

                break;
            }
        }
    }



    // Get the slice of payments for current page

    $payments = array_slice($allPayments, $startIndex, $perPage);



    // Check if there are more payments

    $hasMore = ($startIndex + $perPage) < count($allPayments);

    $lastId = !empty($payments) ? end($payments)['id'] : null;



    return [

        'payments' => $payments,

        'has_more' => $hasMore,

        'last_id' => $lastId,

        'total_count' => count($allPayments) // Added total count

    ];
}



function refreshFailedTransactions()

{

    $transactions = loadPaymentsFromJson(true); // fresh load

    $updated = false;



    foreach ($transactions as &$txn) {

        if ($txn['status'] !== 'succeeded') {

            try {

                $pi = fetchStripeData("payment_intents/" . $txn['id']);

                if (isset($pi['status']) && $txn['status'] !== $pi['status']) {

                    $txn['status'] = $pi['status'];

                    $updated = true;
                }
            } catch (Exception $e) {

                continue;
            }
        }
    }



    if ($updated) {

        savePaymentsToJson($transactions);
    }



    return $transactions;
}



function searchPaymentsInJson($query, $limit = 50)

{

    $allPayments = loadPaymentsFromJson(); // Uses memory cache

    $query = strtolower(trim($query));

    $results = [];



    if (empty($allPayments) || strlen($query) < 2) {

        return ['payments' => [], 'total_found' => 0];
    }



    foreach ($allPayments as $payment) {

        $matches = false;



        // Exact ID match

        if (strpos(strtolower($payment['id']), $query) !== false) {

            $matches = true;
        }

        // Email match

        elseif (strpos(strtolower($payment['customer_email']), $query) !== false) {

            $matches = true;
        }

        // Name match

        elseif (strpos(strtolower($payment['customer_name']), $query) !== false) {

            $matches = true;
        }

        // Status match

        elseif (strpos(strtolower($payment['status']), $query) !== false) {

            $matches = true;
        }

        // Amount match

        elseif (strpos((string)$payment['amount_float'], $query) !== false) {

            $matches = true;
        }



        if ($matches) {

            $results[] = $payment;



            // Early termination for performance

            if (count($results) >= $limit) {

                break;
            }
        }
    }



    return ['payments' => $results, 'total_found' => count($results)];
}



function fetchStripeData($endpoint, $params = [])

{

    global $stripeSecretKey;



    // error_log("Fetching from Stripe API: $endpoint with params: " . json_encode($params));



    $ch = curl_init();

    $url = "https://api.stripe.com/v1/$endpoint";



    if (!empty($params)) {

        $url .= '?' . http_build_query($params);
    }



    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 second timeout

    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 second connect timeout

    curl_setopt($ch, CURLOPT_HTTPHEADER, [

        "Authorization: Bearer " . $stripeSecretKey

    ]);



    $response = curl_exec($ch);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $error = curl_error($ch);

    curl_close($ch);



    if ($error) {

        error_log("cURL error: $error");

        return ['error' => $error];
    }



    if ($httpCode !== 200) {

        error_log("HTTP error: $httpCode, Response: $response");

        return ['error' => "HTTP $httpCode", 'response' => $response];
    }



    $decoded = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {

        error_log("JSON decode error: " . json_last_error_msg());

        return ['error' => 'Invalid JSON response'];
    }



    // error_log("Successfully fetched " . (isset($decoded['data']) ? count($decoded['data']) : 0) . " items from $endpoint");

    return $decoded;
}



function processPayment($payment)

{

    $dt = new DateTime('@' . $payment['created']);

    $dt->setTimezone(new DateTimeZone('Asia/Karachi'));



    $customer = $payment['customer'] ?? [];



    return [

        'id' => $payment['id'],

        'customer_name' => is_array($customer) ? ($customer['name'] ?? '-') : '-',

        'customer_email' => is_array($customer) ? ($customer['email'] ?? '-') : '-',

        'amount' => $payment['amount'],

        'amount_float' => $payment['amount'] / 100,

        'currency' => strtoupper($payment['currency']),

        'status' => $payment['status'],

        'created' => $payment['created'],

        'created_human' => $dt->format('jS \o\f F Y h:i:s A l')

    ];
}



function getCustomerFromCheckoutSession(&$payment)

{

    $sessions = fetchStripeData('checkout/sessions', ['payment_intent' => $payment['id']]);



    if (isset($sessions['data'][0]['customer_details'])) {

        $details = $sessions['data'][0]['customer_details'];

        $payment['customer_email'] = $details['email'] ?? $payment['customer_email'];

        $payment['customer_name'] = $details['name'] ?? $payment['customer_name'];
    }



    return $payment;
}



function getSinglePayment($id)
{
    set_time_limit(15); // Limit to 15 seconds

    $typeMap = [
        "payment_intent.payment_failed" => "❌ Payment Failed",
        "payment_intent.requires_action" => "⚠️ Action Required",
        "payment_intent.created" => "✅ Payment Started",
        "three_d_secure.authenticated" => "🔒 3D Secure Authenticated",
        "charge.failed" => "❌ Charge Failed",
        "charge.succeeded" => "✅ Charge Successful",
        "radar.blocked" => "🚫 Blocked by Radar",
        "radar.early_fraud_warning.created" => "⚠️ Early Fraud Warning",
    ];

    $methodMap = [
        "card" => ["label" => "Credit / Debit Card", "icon" => "💳"],
        "cashapp" => ["label" => "Cash App", "icon" => "💸"],
        "klarna" => ["label" => "Klarna", "icon" => "🛍️"],
        "paypal" => ["label" => "PayPal", "icon" => "🅿️"],
        "stripe" => ["label" => "Stripe", "icon" => "🔵"],
        "us_bank_account" => ["label" => "Bank Account", "icon" => "🏦"],
        "afterpay_clearpay" => ["label" => "Afterpay / Clearpay", "icon" => "🕒"],
        "affirm" => ["label" => "Affirm", "icon" => "📆"],
        "google_pay" => ["label" => "Google Pay", "icon" => "📱"],
        "alipay" => ["label" => "Alipay", "icon" => "💼"],
        "wechat_pay" => ["label" => "WeChat Pay", "icon" => "💬"],
        "grabpay" => ["label" => "GrabPay", "icon" => "🚗"],
        "ideal" => ["label" => "iDEAL", "icon" => "🇳🇱"],
        "bancontact" => ["label" => "Bancontact", "icon" => "🇧🇪"],
        "giropay" => ["label" => "giropay", "icon" => "🇩🇪"],
        "eps" => ["label" => "EPS", "icon" => "🇦🇹"],
        "p24" => ["label" => "Przelewy24", "icon" => "🇵🇱"],
        "fpx" => ["label" => "FPX", "icon" => "🇲🇾"],
        "sofort" => ["label" => "Sofort", "icon" => "🇪🇺"],
        "boleto" => ["label" => "Boleto", "icon" => "🇧🇷"],
        "oxxo" => ["label" => "OXXO", "icon" => "🇲🇽"],
    ];

    // Step 1: Check if ID is Checkout Session or PaymentIntent
    if (strpos($id, 'cs_') === 0) {
        $checkoutData = fetchStripeData("checkout/sessions/$id");
        $paymentIntentId = $checkoutData['payment_intent'] ?? null;
    } else {
        $paymentIntentId = $id;
    }

    if (!$paymentIntentId) {
        return ['error' => 'Invalid payment ID'];
    }

    // Step 2: Get PaymentIntent
    $paymentData = fetchStripeData("payment_intents/$paymentIntentId");

    if (!isset($paymentData['created'])) {
        return ['error' => 'Invalid Payment Intent ID'];
    }

    $dt = new DateTime('@' . $paymentData['created']);
    $dt->setTimezone(new DateTimeZone('Asia/Karachi')); // Pakistan timezone set
    $formattedDate = $dt->format('jS \o\f F Y h:i A l');

    // Step 3: Get Charge using latest_charge ID
    $chargeData = null;
    $cashAppDetails = null;
    $walletDetails = null;
    
    if (!empty($paymentData['latest_charge'])) {
        $chargeData = fetchStripeData("charges/{$paymentData['latest_charge']}");

        // Handle Cash App payments
        if (
            isset($chargeData['payment_method_details']['type']) &&
            $chargeData['payment_method_details']['type'] === 'cashapp'
        ) {
            $cashappInfo = $chargeData['payment_method_details']['cashapp'] ?? [];
            $cashAppDetails = [
                "buyer_name" => $cashappInfo['buyer_full_name'] ?? '-',
                "cashtag" => $cashappInfo['cashtag'] ?? '-'
            ];
        }
        
        // Handle wallet payments (Google Pay, Apple Pay, etc.)
        if (
            isset($chargeData['payment_method_details']['type']) &&
            $chargeData['payment_method_details']['type'] === 'card'
        ) {
            $cardDetails = $chargeData['payment_method_details']['card'] ?? [];
            $walletType = $cardDetails['wallet']['type'] ?? null;
            
            if ($walletType) {
                switch ($walletType) {
                    case 'google_pay':
                        $walletDetails = [
                            "type" => "google_pay",
                            "label" => "Google Pay",
                            "icon" => "📱",
                            "transaction_id" => $cardDetails['wallet']['dynamic_last4'] ?? null
                        ];
                        break;
                    case 'apple_pay':
                        $walletDetails = [
                            "type" => "apple_pay",
                            "label" => "Apple Pay",
                            "icon" => "🍎",
                            "transaction_id" => $cardDetails['wallet']['dynamic_last4'] ?? null
                        ];
                        break;
                    default:
                        $walletDetails = [
                            "type" => $walletType,
                            "label" => ucfirst(str_replace('_', ' ', $walletType)),
                            "icon" => "📱"
                        ];
                }
            }
        }
    }

    // Step 4: Customer Info
    $customerData = null;
    if (!empty($checkoutData['customer_details'])) {
        $customerData = [
            'name' => $checkoutData['customer_details']['name'] ?? null,
            'email' => $checkoutData['customer_details']['email'] ?? null,
            'phone' => $checkoutData['customer_details']['phone'] ?? null,
            'address' => $checkoutData['customer_details']['address']['country'] ?? null,
        ];
    } elseif (!empty($paymentData['customer'])) {
        $customer = fetchStripeData("customers/{$paymentData['customer']}");
        $customerData = [
            'name' => $customer['name'] ?? null,
            'email' => $customer['email'] ?? null,
            'phone' => $customer['phone'] ?? null,
            'address' => $customer['address']['country'] ?? null,
        ];
    }

    // Step 5: Payment Method Info
    $paymentMethodData = null;
    $billingDetails = ['name' => null, 'email' => null, 'phone' => null];

    if (!empty($paymentData['payment_method'])) {
        $paymentMethodData = fetchStripeData("payment_methods/{$paymentData['payment_method']}");

        if (!empty($paymentMethodData['billing_details'])) {
            $billingDetails = [
                'name' => $paymentMethodData['billing_details']['name'] ?? null,
                'email' => $paymentMethodData['billing_details']['email'] ?? null,
                'phone' => $paymentMethodData['billing_details']['phone'] ?? null,
            ];
        }
    }

    // Step 6: Get Recent Events (with pagination)
    $recentEvents = [];
    try {
        $hasMore = true;
        $lastEventId = null;
        $maxPages = 5; // safety limit (5 * 100 = 500 events)
        $page = 0;

        while ($hasMore && $page < $maxPages) {
            $params = [
                'limit' => 100,
                'type'  => 'payment_intent.*',
            ];
            if ($lastEventId) {
                $params['starting_after'] = $lastEventId;
            }

            $eventsData = fetchStripeData('events', $params);

            foreach ($eventsData['data'] ?? [] as $event) {
                $obj = $event['data']['object'] ?? [];
                if (($obj['id'] ?? null) != $paymentIntentId) {
                    continue;
                }

                $dt = new DateTime('@' . $event['created']);
                $dt->setTimezone(new DateTimeZone('Asia/Karachi'));

                // default empty
                $reasonMessage = "";

                // agar payment failed hai
                if (isset($obj['last_payment_error']['message'])) {
                    $reasonMessage = $obj['last_payment_error']['message'];
                } elseif (isset($obj['charges']['data'][0]['failure_message'])) {
                    $reasonMessage = $obj['charges']['data'][0]['failure_message'];
                }

                $recentEvents[] = [
                    "type"    => $event['type'],
                    "label"   => $typeMap[$event['type']] ?? ucwords(str_replace(['_', '.'], ' ', $event['type'])),
                    "created" => $dt->format('d-M-Y h:iA'),
                    "message" => $reasonMessage,
                ];
            }

            $hasMore     = $eventsData['has_more'] ?? false;
            $lastEventId = end($eventsData['data'])['id'] ?? null;
            $page++;
        }
    } catch (Exception $e) {
        error_log("Events fetch error: " . $e->getMessage());
    }

    // Payment method display
    $paymentMethodType = null;
    $paymentMethodDisplay = null;

    if ($paymentMethodData) {
        $rawType = $paymentMethodData['type'] ?? null;
        $paymentMethodType = $rawType;
        
        // Check if this is a wallet payment (like Google Pay)
        if ($walletDetails) {
            $paymentMethodDisplay = [
                "label" => $walletDetails['label'],
                "icon" => $walletDetails['icon']
            ];
        } else {
            $paymentMethodDisplay = $methodMap[$rawType] ?? [
                "label" => $rawType ? ucfirst(str_replace('_', ' ', $rawType)) : "Unknown",
                "icon" => "❔"
            ];
        }
    }

    return [
        'payment' => $paymentData,
        'created' => $formattedDate,
        'customer_data' => $customerData,
        'charge_data' => $chargeData,
        'payment_method_data' => $paymentMethodData,
        'billing_details' => $billingDetails,
        'cash_app_details' => $cashAppDetails,
        'wallet_details' => $walletDetails,
        'amount' => $paymentData['amount'] / 100,
        'recent_events' => $recentEvents,
        'payment_method_type' => $paymentMethodType,
        'payment_method_display' => $paymentMethodDisplay,
    ];
}




if (isset($argv) && in_array('background_sync=1', $argv)) {

    runBackgroundSync();

    exit;
}



// Handle AJAX requests

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {

    header('Content-Type: application/json');



    try {

        if (isset($_GET['action']) && $_GET['action'] === 'get_allowed_urls') {

            echo json_encode(['urls' => loadAllowedUrls()]);

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'save_allowed_urls') {

            $input = json_decode(file_get_contents('php://input'), true);

            if (isset($input['urls']) && is_array($input['urls'])) {

                saveAllowedUrls($input['urls']);

                echo json_encode(['success' => true, 'message' => 'Allowed URLs updated successfully']);
            } else {

                echo json_encode(['error' => 'Invalid URLs data']);
            }

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'sync_status') {

            echo json_encode(getSyncStatus());

            exit;
        } elseif (isset($_GET['search'])) {

            $searchQuery = $_GET['search'];

            if (strlen($searchQuery) < 2) {

                echo json_encode(['error' => 'Search query too short', 'payments' => [], 'total_found' => 0]);

                exit;
            }

            echo json_encode(searchPaymentsInJson($searchQuery));

            exit;
        } elseif (isset($_GET['id'])) {

            if (!class_exists('\Stripe\Stripe')) {

                echo json_encode(['error' => 'Stripe library not available for payment details']);

                exit;
            }

            echo json_encode(getSinglePayment($_GET['id']));

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'sync') {

            if (!class_exists('\Stripe\Stripe')) {

                echo json_encode(['error' => 'Stripe library not available for sync']);

                exit;
            }

            $syncResult = syncNewPayments();

            echo json_encode(['synced' => $syncResult, 'message' => "Synced $syncResult new payments"]);

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'status_refresh') {

            header('Content-Type: application/json'); // 👈 force JSON header



            $data = refreshFailedTransactions();



            // ensure $data array hai

            if (!is_array($data)) {

                $data = [];
            }



            setSyncStatus('completed', count($data));



            echo json_encode([

                'message' => 'Status refreshed',

                'total_records' => count($data)

            ]);

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'full_sync') {

            if (!class_exists('\Stripe\Stripe')) {

                echo json_encode(['error' => 'Stripe library not available for full sync']);

                exit;
            }

            $started = startBackgroundSync();

            echo json_encode(['started' => $started, 'message' => $started ? 'Full sync started in background' : 'Sync already running']);

            exit;
        } elseif (isset($_GET['action']) && $_GET['action'] === 'start_background_sync') {

            if (!class_exists('\Stripe\Stripe')) {

                echo json_encode(['error' => 'Stripe library not available for sync']);

                exit;
            }

            $started = startBackgroundSync();

            echo json_encode(['started' => $started, 'message' => $started ? 'Background sync started' : 'Sync already running']);

            exit;
        }
    } catch (Exception $e) {

        error_log("AJAX error: " . $e->getMessage());

        echo json_encode(['error' => 'Request failed: ' . $e->getMessage(), 'payments' => []]);

        exit;
    }
}



$syncStatus = getSyncStatus();

$allPayments = loadPaymentsFromJson();



$shouldStartSync = false;

$dataAge = 0;



if (empty($allPayments)) {

    $shouldStartSync = true; // No data at all

    error_log("No payments data found, starting sync...");
} else {

    // Check if data is older than 1 minute (60 seconds)

    $dataAge = time() - $syncStatus['last_sync'];

    if ($dataAge > 60) { // 5 minute

        $shouldStartSync = true; // Data is old

        // error_log("Data is " . round($dataAge / 60) . " minutes old, starting sync...");

    }
}



// Start background sync if needed (non-blocking)

// if ($shouldStartSync && $syncStatus['status'] !== 'running' && $stripeSecretKey) {

//     error_log("Starting background sync process...");

//     $syncStarted = startBackgroundSync();

//     error_log("Background sync started: " . ($syncStarted ? 'yes' : 'no'));

//     // Update sync status immediately so page knows sync is starting

//     $syncStatus = getSyncStatus();

// }



$startingAfter = $_GET['starting_after'] ?? null;

$endingBefore  = $_GET['ending_before'] ?? null;

$perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 50;

$data = getAllPaymentsFromJson($startingAfter, $perPage, $endingBefore);



// AUTO BACKGROUND STATUS REFRESH TRIGGER

// autoBackgroundStatusRefresh();
