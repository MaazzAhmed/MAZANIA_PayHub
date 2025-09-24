<?php
header('Content-Type: application/json');

$keysPath = __DIR__ . '/storage/paymentkeys.json';
if (!file_exists($keysPath)) {
    die(json_encode(['error' => 'PayPal credentials not configured']));
}

$keys = json_decode(file_get_contents($keysPath), true);
if (!$keys || !isset($keys['paypal']['client_id']) || !isset($keys['paypal']['client_secret'])) {
    die(json_encode(['error' => 'PayPal credentials not configured']));
}

$clientId = $keys['paypal']['client_id'];
$clientSecret = $keys['paypal']['client_secret'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $token = $_GET['token'] ?? '';
    $payerId = $_GET['PayerID'] ?? '';
    
    if (empty($token) || empty($payerId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing token or PayerID']);
        exit;
    }

    // Get access token
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://api-m.sandbox.paypal.com/v1/oauth2/token',
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Accept-Language: en_US'
        ],
        CURLOPT_USERPWD => $clientId . ':' . $clientSecret,
        CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
        CURLOPT_RETURNTRANSFER => true
    ]);
    
    $authResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($httpCode !== 200) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve PayPal access token']);
        exit;
    }
    
    $authData = json_decode($authResponse, true);
    $accessToken = $authData['access_token'] ?? '';
    
    if (empty($accessToken)) {
        http_response_code(500);
        echo json_encode(['error' => 'Invalid access token received']);
        exit;
    }

    // Capture payment
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api-m.sandbox.paypal.com/v2/checkout/orders/$token/capture",
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ],
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true
    ]);
    
    $captureResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($httpCode !== 201) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to capture payment']);
        exit;
    }
    
    $captureData = json_decode($captureResponse, true);
    
    // Extract payment details
    $amount = $captureData['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? '0';
    $currency = $captureData['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? '';
    $transactionId = $captureData['purchase_units'][0]['payments']['captures'][0]['id'] ?? '';
    $productName = $captureData['purchase_units'][0]['description'] ?? 'N/A';
    $customerName = ($captureData['payer']['name']['given_name'] ?? '') . ' ' . ($captureData['payer']['name']['surname'] ?? '');
    
    // Render success page (you would create a payment_success.html template)
    // For API response:
    echo json_encode([
        'amount_paid' => $amount,
        'currency' => $currency,
        'transaction_id' => $transactionId,
        'product_name' => $productName,
        'customer_name' => $customerName
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
?>