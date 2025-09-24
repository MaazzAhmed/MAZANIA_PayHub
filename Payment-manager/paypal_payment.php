<?php

header('Content-Type: application/json');



// ---------- Config & Credential Check ----------

$keysPath = __DIR__ . '/storage/paymentkeys.json';

if (!file_exists($keysPath)) {

    die(json_encode(['error' => 'Payment keys file not found']));

}



$keys = json_decode(file_get_contents($keysPath), true);

if (!$keys || !isset($keys['paypal']['client_id']) || !isset($keys['paypal']['client_secret'])) {

    die(json_encode(['error' => 'PayPal credentials not configured']));

}



$clientId = $keys['paypal']['client_id'];

$clientSecret = $keys['paypal']['client_secret'];



// ---------- Get PayPal Access Token ----------

function getPayPalAccessToken($clientId, $clientSecret)

{

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, 'https://api-m.sandbox.paypal.com/v1/oauth2/token');

    curl_setopt($ch, CURLOPT_HTTPHEADER, [

        'Accept: application/json',

        'Accept-Language: en_US'

    ]);

    curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);

    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



    $response = curl_exec($ch);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);



    if ($httpCode != 200) {

        return false;

    }



    $data = json_decode($response, true);

    return $data['access_token'] ?? false;

}



// ---------- Generate TinyURL ----------

function generateTinyURL($longUrl)

{

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://tinyurl.com/api-create.php?url=" . urlencode($longUrl));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $shortUrl = curl_exec($ch);

    curl_close($ch);



    return $shortUrl ?: $longUrl; // fallback if failed

}



// ---------- Handle POST Request ----------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = json_decode(file_get_contents('php://input'), true);



    if (empty($input['product_name']) || empty($input['price']) || empty($input['currency'])) {

        http_response_code(400);

        echo json_encode(['error' => 'Product name, price and currency are required']);

        exit;

    }



    $accessToken = getPayPalAccessToken($clientId, $clientSecret);

    if (!$accessToken) {

        http_response_code(500);

        echo json_encode(['error' => 'Failed to authenticate with PayPal']);

        exit;

    }



    // Success and cancel URLs

    $baseUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

    $successUrl = $baseUrl . "/paypal-payment-success.php";

    $cancelUrl = $baseUrl . "/paypal-payment-cancel.php";



    // ---------- Create PayPal Order ----------

    $orderPayload = [

        "intent" => "CAPTURE",

        "purchase_units" => [[

            "amount" => [

                "currency_code" => $input['currency'],

                "value" => $input['price']

            ],

            "description" => "Payment for " . $input['product_name']

        ]],

        "application_context" => [

            "brand_name" => "Digital Service",

            "landing_page" => "NO_PREFERENCE",

            "user_action" => "PAY_NOW",

            "return_url" => $successUrl,

            "cancel_url" => $cancelUrl

        ]

    ];



    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, 'https://api-m.sandbox.paypal.com/v2/checkout/orders');

    curl_setopt($ch, CURLOPT_HTTPHEADER, [

        'Content-Type: application/json',

        'Authorization: Bearer ' . $accessToken

    ]);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderPayload));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



    $response = curl_exec($ch);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);



    if ($httpCode == 201) {

        $responseData = json_decode($response, true);



        foreach ($responseData['links'] as $link) {

            if ($link['rel'] === 'approve') {

                $long_url = $link['href'];

                $tiny_url = generateTinyURL($long_url);



                $price_amount = $input['price'];

                $price_unit = $input['currency'];

                $product_name = $input['product_name'];
                $account = $input['account'];



                $newLink = [

                    'id' => uniqid(),

                    'short_url' => $tiny_url,

                    'long_url' => $long_url,

                    'amount' => $price_amount,

                    'currency' => $price_unit,

                    'product_name' => $product_name,

                    'type' => 'PayPal',
                    'account' => $account,

                    'created_at' => date('Y-m-d H:i:s')

                ];



                $paymentLinksPath = __DIR__ . '/storage/payment_links.json';

                $existingLinks = [];



                if (file_exists($paymentLinksPath)) {

                    $jsonContent = file_get_contents($paymentLinksPath);

                    $existingLinks = json_decode($jsonContent, true);

                    if (!is_array($existingLinks)) {

                        $existingLinks = [];

                    }

                }



                $existingLinks[] = $newLink;

                file_put_contents($paymentLinksPath, json_encode($existingLinks, JSON_PRETTY_PRINT));



                echo json_encode(['payment_link' => $tiny_url]);

                exit;

            }

        }

    }



    http_response_code(500);

    echo json_encode(['error' => 'Failed to create PayPal order']);

    exit;

}



http_response_code(405);

echo json_encode(['error' => 'Method not allowed']);

