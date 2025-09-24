<?php
require 'vendor/autoload.php';
date_default_timezone_set('Asia/Karachi');

use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;
use Stripe\Checkout\Session;

// Hardcoded configuration
$HARDCODED_ACCESS_TOKEN = "MMEDEV";
$BASE_URL = "https://" . $_SERVER['HTTP_HOST'];
function debugLog($message)
{
    $logFile = __DIR__ . '/storage/debug.log';
    $time = date('Y-m-d H:i:s');
    $entry = "[$time] $message\n";
    file_put_contents($logFile, $entry, FILE_APPEND);
}
// Initialize configuration
  $folderPath = dirname($_SERVER['SCRIPT_NAME']);




$config = [
    'stripe_keys_path' => __DIR__ . '/storage/paymentkeys.json',
    'rate_limits' => [
        'max_requests' => 5,
        'time_period' => 60,
        'ban_time' => 86400,
        'storage_path' => __DIR__ . '/storage/rate_limits/'
    ],
    'api_routes' => [
        'payment_init' => '/paymentapi.php/api/payment/init',
        'payment_callback' => $folderPath.'/paymentapi.php/api/payment/callback'
    ]
];

// Helper functions
function getClientIP()
{
    foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            return $_SERVER[$key];
        }
    }
    return 'unknown';
}

function checkRateLimit($ip, $config)
{
    $ipFile = $config['storage_path'] . md5($ip) . '.json';
    $now = time();

    if (file_exists($ipFile)) {
        $data = json_decode(file_get_contents($ipFile), true);

        if (isset($data['banned_until']) && $data['banned_until'] > $now) {
            return false;
        }

        if (isset($data['first_request_time']) && ($now - $data['first_request_time']) <= $config['time_period']) {
            if ($data['request_count'] >= $config['max_requests']) {
                $data['banned_until'] = $now + $config['ban_time'];
                file_put_contents($ipFile, json_encode($data));
                return false;
            }
        } else {
            $data = ['first_request_time' => $now, 'request_count' => 0];
        }
    } else {
        $data = ['first_request_time' => $now, 'request_count' => 0];
    }

    $data['request_count']++;
    file_put_contents($ipFile, json_encode($data));
    return true;
}

function validateAccessToken($token)
{
    global $HARDCODED_ACCESS_TOKEN;
        // file_put_contents(__DIR__ . "/storage/debug_token.log", "Sent: [$token], Expected: [$HARDCODED_ACCESS_TOKEN]\n", FILE_APPEND);

    return $token === $HARDCODED_ACCESS_TOKEN;
}

function routeMatches($requestUri, $routePath)
{
    $requestPath = parse_url($requestUri, PHP_URL_PATH);
    return strpos($requestPath, $routePath) !== false;
}

function cleanOldCheckoutSessions($dir, $expirySeconds = 600)
{
    if (!is_dir($dir)) return;

    foreach (glob($dir . '*.json') as $file) {
        $data = json_decode(file_get_contents($file), true);
        if (!$data) continue;

        $createdAt = $data['created_at'] ?? 0;
        if ($createdAt > 0 && (time() - $createdAt) > $expirySeconds) {
            unlink($file);
        }
    }
}

function logPaymentRequest($data)
{
    $logFile = __DIR__ . '/storage/paymentrequestlog.json';
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0777, true);
    }

    // Use the provided SiteUrl if available, otherwise check referrer
    $siteUrl = $data['SiteUrl'] ?? ($_SERVER['HTTP_REFERER'] ?? 'unknown');
    
    // Filter out Stripe URLs only if we don't have a stored original referrer
    if (strpos($siteUrl, 'https://checkout.stripe.com') !== false && !isset($data['SiteUrl'])) {
        $siteUrl = 'unknown';
    }
    
    $logs = file_exists($logFile) ? json_decode(file_get_contents($logFile), true) : [];
    $logs[] = [
        'SiteUrl'       => $siteUrl,
        'IP'            => getClientIP(),
        'OrderId'       => $data['order_token'] ?? null,
        'DateTime'      => date('Y-m-d H:i:s'),
        'RequestStatus' => $data['RequestStatus'] ?? 'POST',
        'APIUrl'        => $_SERVER['REQUEST_URI']
    ];
    file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT));
}   

function getRequestData()
{
    $data = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $rawData = file_get_contents('php://input');
        if (!empty($rawData) && strpos($rawData, '{') === 0) {
            $jsonData = json_decode($rawData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = array_merge($_POST, $jsonData);
            } else {
                $data = $_POST;
            }
        } else {
            $data = $_POST;
        }
    } else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $data = $_GET;
    }

    return $data;
}

// Main application logic
try {
    if (!checkRateLimit(getClientIP(), $config['rate_limits'])) {
        header('HTTP/1.1 429 Too Many Requests');
        die("Too many requests. Please try again later.");
    }

    if (!file_exists($config['stripe_keys_path'])) {
        throw new Exception("Payment configuration not found");
    }

    $keys = json_decode(file_get_contents($config['stripe_keys_path']), true);
    $stripeSecretKey = $keys['stripe']['secret_key'] ?? null;

    if (!$stripeSecretKey) {
        throw new Exception("Stripe configuration error");
    }

    Stripe::setApiKey($stripeSecretKey);

    $requestUri = $_SERVER['REQUEST_URI'];
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    // debugLog("Request: Method=$method URI=$requestUri IP=" . getClientIP());

    // ===================== Payment Init (POST or GET) =====================
    if (routeMatches($requestUri, $config['api_routes']['payment_init'])) {
        // debugLog("Matched route: payment_init");
    $originalReferrer = $_SERVER['HTTP_REFERER'] ?? 'unknown';

        cleanOldCheckoutSessions(__DIR__ . '/storage/checkout_sessions/');

        $requestData = getRequestData();

        $accessToken = $requestData['access_token'] ?? '';
        if (!validateAccessToken($accessToken)) {
            header('HTTP/1.1 401 Unauthorized');
            die(json_encode([
                "error" => "Invalid access token"
            ]));
        }

        $productName = $requestData['product_name'] ?? 'Digital Service';
        $amount = (float)($requestData['amount'] ?? 0);
        $currency = strtoupper($requestData['currency'] ?? 'USD');
        $callbackUrl = $requestData['callback_url'] ?? '';
        $cancelledUrl = $requestData['cancelled_url'] ?? '';
        $orderToken = $requestData['order_token'] ?? '';
$originalSiteUrl = $requestData['original_site_url'] ?? ($_SERVER['HTTP_REFERER'] ?? 'unknown');

        $missingParams = [];

        if (empty($productName)) $missingParams[] = 'product_name';
        if ($amount <= 0) $missingParams[] = 'amount';
        if (empty($callbackUrl)) $missingParams[] = 'callback_url';
        if (empty($cancelledUrl)) $missingParams[] = 'cancelled_url';
        if (empty($orderToken)) $missingParams[] = 'order_token';

        if (!empty($missingParams)) {
            header('HTTP/1.1 400 Bad Request');
            die(json_encode([
                "error" => "Missing required parameters",
                "missing" => $missingParams
            ]));
        }

        $storageDir = __DIR__ . '/storage/checkout_sessions/';
        $sessionFile = $storageDir . $orderToken . '.json';

        if (file_exists($sessionFile)) {
            $existingSession = json_decode(file_get_contents($sessionFile), true);
            $createdAt = $existingSession['created_at'] ?? 0;
            $now = time();
            if ($createdAt > 0 && ($now - $createdAt) > 600) {
                unlink($sessionFile);
            } elseif ($existingSession) {
                $dataMatches = (
                    ($existingSession['amount'] ?? 0) == $amount &&
                    strtolower($existingSession['currency'] ?? '') === strtolower($currency) &&
                    strtolower(trim($existingSession['product_name'] ?? '')) === strtolower(trim($productName)) &&
                    strtolower(trim($existingSession['callback_url'] ?? '')) === strtolower(trim($callbackUrl)) &&
                    strtolower(trim($existingSession['cancelled_url'] ?? '')) === strtolower(trim($cancelledUrl))
                );
                if ($dataMatches) {
                    try {
                        $session = Session::retrieve($existingSession['session_id']);
                        if ($session->payment_status !== 'paid') {
                            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                                header("Location: " . $session->url);
                                exit;
                            } else {
                                header('Content-Type: application/json');
                                echo json_encode([
                                    'success' => true,
                                    'checkout_url' => $session->url,
                                    'existing_session' => true
                                ]);
                                exit;
                            }
                        }
                    } catch (Exception $e) {
                    }
                }
            }
        }

        $existingProducts = Product::all(['limit' => 100, 'active' => true]);
        $product = null;
        foreach ($existingProducts->data as $p) {
            if (strtolower(trim($p->name)) === strtolower(trim($productName))) {
                $product = $p;
                break;
            }
        }
        if (!$product) {
            header('HTTP/1.1 400 Bad Request');
            die(json_encode(["error" => "Product not found in Stripe"]));
        }

        $price = Price::create([
            'product' => $product->id,
            'unit_amount' => $amount * 100,
            'currency' => strtolower($currency),
            'metadata' => [
                'timestamp' => time(),
                'order_token' => $orderToken
            ]
        ]);

        $checkoutSession = Session::create([
            // 'payment_method_types' => ['card', 'cashapp', 'link'],
            'line_items' => [[
                'price' => $price->id,
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $BASE_URL . $config['api_routes']['payment_callback'] .
                '?status=success&session_id={CHECKOUT_SESSION_ID}&order_token=' . urlencode($orderToken),
            'cancel_url' => $BASE_URL . $config['api_routes']['payment_callback'] .
                '?status=cancel&session_id={CHECKOUT_SESSION_ID}&order_token=' . urlencode($orderToken)
        ]);

        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0777, true);
        }
        $sessionData = [
            'session_id' => $checkoutSession->id,
            'callback_url' => $callbackUrl,
            'cancelled_url' => $cancelledUrl,
            'order_token' => $orderToken,
            'product_name' => $productName,
            'amount' => $amount,
            'currency' => $currency,
            'created_at' => time(),
                    'original_referrer' => $originalReferrer // Store the original referrer

        ];
        file_put_contents($sessionFile, json_encode($sessionData));

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            header("Location: " . $checkoutSession->url);
            exit;
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'checkout_url' => $checkoutSession->url
            ]);
        }
        logPaymentRequest([
            'order_token'    => $orderToken,
            'RequestStatus'  => $method,
                    'SiteUrl' => $originalReferrer // Use the stored referrer

        ]);
        exit;
    }


    // ===================== Payment Callback (GET) =====================
   // ===================== Payment Callback (GET) =====================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && routeMatches($requestUri, $config['api_routes']['payment_callback'])) {
    // debugLog("Matched route: payment_callback");

    $orderToken = $_GET['order_token'] ?? null;
    if (empty($orderToken)) {
        throw new Exception("Missing order token");
    }

    $sessionFile = __DIR__ . '/storage/checkout_sessions/' . $orderToken . '.json';
    if (!file_exists($sessionFile)) {
        throw new Exception("Order not found");
    }

    $stripeData = json_decode(file_get_contents($sessionFile), true);
    if (!$stripeData) {
        throw new Exception("Invalid order data");
    }

    $status = $_GET['status'] ?? 'error';
    $sessionId = $_GET['session_id'] ?? $stripeData['session_id'] ?? '';

    // Use the stored original referrer instead of current HTTP_REFERER
    $originalReferrer = $stripeData['original_referrer'] ?? 'unknown';

    if ($status === 'cancel') {
        $cancelUrl = $stripeData['cancelled_url'] ?? $stripeData['callback_url'];
        $cancelUrl .= (strpos($cancelUrl, '?') === false ? '?' : '&') .
            http_build_query([
                'order_token' => $stripeData['order_token'],
                'status' => 'cancel',
                'session_id' => $sessionId
            ]);
        header("Location: {$cancelUrl}");
        exit;
    }

    // 🔹 Convert "true"/"false" to "success"/"cancel"
    if ($status === 'true') {
        $status = 'success';
    } elseif ($status === 'false') {
        $status = 'cancel';
    }

    $callbackParams = [
        'after_payment_token' => $stripeData['order_token'],
        'xxxpayment_status'   => $status,  // ab sirf success/cancel milega
        'payment_id' => $sessionId
    ];

    if (!empty($sessionId) && $status === 'success') {
        try {
            $session = Session::retrieve($sessionId);
            if (isset($session->payment_intent)) {
                $callbackParams['payment_intent_id'] = $session->payment_intent;
            }
        } catch (Exception $e) {
        }
    }

    $callbackUrl = $stripeData['callback_url'] . '?' . http_build_query($callbackParams);

    if ($status === 'success' && file_exists($sessionFile)) {
        unlink($sessionFile);
    }
    logPaymentRequest([
        'order_token'    => $stripeData['order_token'],
        'RequestStatus'  => $status,
        'SiteUrl'        => $originalReferrer
    ]);
    header("Location: {$callbackUrl}");
    exit;
}


    // debugLog("No route matched for: $method $requestUri");
    header('HTTP/1.1 404 Not Found');
    die("Endpoint not found");
} catch (Exception $e) {
    if (isset($orderToken)) {
        $sessionFile = __DIR__ . '/storage/checkout_sessions/' . $orderToken . '.json';
        if (file_exists($sessionFile)) {
            unlink($sessionFile);
        }
    }

    if (isset($_SESSION['stripe_data']['callback_url'])) {
        $errorUrl = $_SESSION['stripe_data']['callback_url'] . '?status=error&message=' . urlencode($e->getMessage());
        header("Location: {$errorUrl}");
        exit;
    } elseif (isset($_SESSION['legacy_stripe_data']['callback_url'])) {
        $errorUrl = $_SESSION['legacy_stripe_data']['callback_url'] . '?status=error&message=' . urlencode($e->getMessage());
        header("Location: {$errorUrl}");
        exit;
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        die("An error occurred: " . $e->getMessage());
    }
}
