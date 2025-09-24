<?php

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);



// Read PayPal credentials

$keysPath = __DIR__ . '/storage/paymentkeys.json';

if (!file_exists($keysPath)) {

    die('Payment keys file not found');

}



$keys = json_decode(file_get_contents($keysPath), true);

if (!$keys || !isset($keys['paypal']['client_id']) || !isset($keys['paypal']['client_secret'])) {

    die('PayPal credentials not configured');

}



$clientId = $keys['paypal']['client_id'];

$clientSecret = $keys['paypal']['client_secret'];



// Get token from URL

$token = $_GET['token'] ?? '';

if (empty($token)) {

    die('Missing payment token');

}



// Get access token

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



if ($httpCode !== 200) {

    die('Failed to authenticate with PayPal');

}



$data = json_decode($response, true);

$accessToken = $data['access_token'] ?? '';

if (empty($accessToken)) {

    die('Invalid access token received');

}



// Capture payment

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v2/checkout/orders/$token/capture");

curl_setopt($ch, CURLOPT_HTTPHEADER, [

    'Content-Type: application/json',

    'Authorization: Bearer ' . $accessToken

]);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);



if ($httpCode !== 201) {

    die('Failed to capture payment');

}



$paymentData = json_decode($response, true);



// Extract payment details with error handling

$amount = $paymentData['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? '0.00';

$currency = $paymentData['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? '';

$transactionId = $paymentData['purchase_units'][0]['payments']['captures'][0]['id'] ?? '';

$productName = $paymentData['purchase_units'][0]['description'] ?? 'N/A';

$customerName = ($paymentData['payer']['name']['given_name'] ?? '') . ' ' . ($paymentData['payer']['name']['surname'] ?? '');

$customerEmail = $paymentData['payer']['email'] ?? 'N/A';

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

        <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">


<meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="assets/style.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Payment Success</title>

    <style>

        .checkmark {

            width: 20px;

            height: 10px;

            border-color: white;

            border-style: solid;

            border-width: 0 0 4px 4px;

            transform: rotate(-45deg);

        }

        .fade-in-up {

            animation: fadeInUp 0.5s forwards;

        }

        .delay-1 {

            animation-delay: 0.3s;

        }

        .delay-2 {

            animation-delay: 0.6s;

        }

        @keyframes fadeInUp {

            from {

                opacity: 0;

                transform: translateY(20px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }

    </style>

</head>

<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">

        <!-- Animated Checkmark -->

        <div class="mb-6">

            <div class="w-20 h-20 bg-green-500 rounded-full mx-auto flex items-center justify-center">

                <div class="checkmark"></div>

            </div>

        </div>

        

        <!-- Success Message -->

        <div class="opacity-0 fade-in-up delay-1">

            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful! <sup>&nbsp; Via Paypal</sup></h1>

            <p class="text-gray-600 mb-8">Your transaction has been completed successfully.</p>

        </div>

        

        <!-- Payment Details -->

        <div class="opacity-0 fade-in-up delay-2 bg-gray-50 rounded-xl p-6 space-y-4">

            <!-- Product Name -->

             <?php 

             if($productName == ''){

             ?>

            <div class="flex justify-between items-center">

                <span class="text-gray-600 font-medium">Product</span>

                <span class="text-gray-800 font-semibold"><?= htmlspecialchars($productName) ?></span>

            </div>

            <?php } ?>

            

            <!-- Amount -->

            <div class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Amount Paid</span>

                <span class="text-2xl font-bold text-green-600"><?= htmlspecialchars($currency) ?> <?= htmlspecialchars($amount) ?></span>

            </div>

            

            <!-- Customer Info -->

            <div class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Customer</span>

                <span class="text-gray-800 font-semibold"><?= htmlspecialchars($customerName) ?></span>

            </div>

             <?php 

             if($customerEmail == ''){

             ?>

            <div class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Customer Email</span>

                <span class="text-gray-800 font-semibold"><?= htmlspecialchars($customerEmail) ?></span>

            </div>

             <?php } ?>

            <!-- Payment ID -->

            <div class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Payment ID</span>

                <span class="text-gray-800 font-mono text-sm bg-gray-200 px-2 py-1 rounded"><?= htmlspecialchars($transactionId) ?></span>

            </div>

        </div>

    </div>



    <script>

        // Animation trigger

        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.opacity-0').forEach(el => {

                el.style.opacity = '1';

            });

        });

    </script>

</body>

</html>