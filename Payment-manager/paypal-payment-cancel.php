<?php

session_start();



if (isset($_GET['token'])) {

    $keysPath = __DIR__ . '/storage/paymentkeys.json';

    $keys = json_decode(file_get_contents($keysPath), true);



    $clientId = $keys['paypal']['client_id'];

    $clientSecret = $keys['paypal']['client_secret'];

    $order_id = $_GET['token'];



    class PayPalApi

    {

        public static $clientId;

        public static $clientSecret;

        private static $environment = 'sandbox';



        private static function getBaseUrl()

        {

            return self::$environment === 'production'

                ? "https://api.paypal.com"

                : "https://api.sandbox.paypal.com";

        }



        private static function getAccessToken()

        {

            $url = self::getBaseUrl() . "/v1/oauth2/token";



            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

            curl_setopt($ch, CURLOPT_POST, 1);

            curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

            curl_setopt($ch, CURLOPT_USERPWD, self::$clientId . ":" . self::$clientSecret);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [

                'Accept: application/json',

                'Accept-Language: en_US'

            ]);



            $response = curl_exec($ch);

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            $curlError = curl_error($ch);

            curl_close($ch);



            $data = json_decode($response, true);



            if ($httpCode !== 200 || !isset($data['access_token'])) {

                file_put_contents(__DIR__ . '/paypal_token_debug.txt', json_encode([

                    'curl_error' => $curlError,

                    'http_code' => $httpCode,

                    'response' => $response

                ], JSON_PRETTY_PRINT));



                throw new Exception("Failed to get access token from PayPal.");

            }



            return $data['access_token'];

        }



        public static function getOrder($orderId)

        {

            $accessToken = self::getAccessToken();

            $url = self::getBaseUrl() . "/v2/checkout/orders/" . $orderId;



            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [

                'Content-Type: application/json',

                'Authorization: Bearer ' . $accessToken

            ]);



            $response = curl_exec($ch);

            curl_close($ch);



            $orderData = json_decode($response, true);



            $buyerFirstName = $orderData['payer']['name']['given_name'] ?? '';

            $buyerLastName  = $orderData['payer']['name']['surname'] ?? '';

            $buyerFullName  = trim($buyerFirstName . ' ' . $buyerLastName);



            return [

                'amount' => $orderData['purchase_units'][0]['amount']['value'],

                'currency' => $orderData['purchase_units'][0]['amount']['currency_code'],

                'status' => $orderData['status'],

                'buyer_name' => $buyerFullName

            ];

        }

    }



    PayPalApi::$clientId = $clientId;

    PayPalApi::$clientSecret = $clientSecret;



    try {

        $order = PayPalApi::getOrder($order_id);

        $buyerName = $order['buyer_name'] ?: 'user';

        $errorMessage = "Payment cancelled by " . $buyerName;

        $amount = $order['amount'];

        $currency = $order['currency'];

        $referenceId = $order_id;

    } catch (Exception $e) {

        $errorMessage = "Payment cancelled by user";

        $amount = $_SESSION['payment_amount'] ?? '0.00';

        $currency = $_SESSION['payment_currency'] ?? 'USD';

        $referenceId = "N/A";

    }

} else {

    $errorMessage = "Payment cancelled by user";

    $amount = $_SESSION['payment_amount'] ?? '0.00';

    $currency = $_SESSION['payment_currency'] ?? 'USD';

    $referenceId = "N/A";

}



$formattedAmount = $currency . ' ' . $amount;

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
<meta name="robots" content="noindex,nofollow">
    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="assets/style.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Payment Cancelled</title>

    <style>

        @keyframes errorShake {

            0%,100%{transform:scale(0) rotate(0deg);opacity:0}

            20%{transform:scale(1.1) rotate(-5deg);opacity:1}

            40%{transform:scale(1.1) rotate(5deg);opacity:1}

            60%{transform:scale(1.1) rotate(-3deg);opacity:1}

            80%{transform:scale(1.1) rotate(3deg);opacity:1}

            90%{transform:scale(1) rotate(0deg);opacity:1}

        }

        .error-icon {animation: errorShake 1s ease-in-out;}

    </style>

</head>

<body class="bg-gradient-to-br from-red-50 to-orange-100 min-h-screen flex items-center justify-center p-4">

<div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">

    <div class="mb-6">

        <div class="w-20 h-20 bg-red-500 rounded-full mx-auto flex items-center justify-center error-icon">

            <div class="relative">

                <div class="w-8 h-1 bg-white transform rotate-45 absolute"></div>

                <div class="w-8 h-1 bg-white transform -rotate-45"></div>

            </div>

        </div>

    </div>



    <div class="text-2xl font-bold text-gray-800 mb-2">Payment Cancelled <sup>&nbsp; Via Paypal</sup></div>

    <p class="text-gray-600 mb-4">You've cancelled the payment process. No amount has been charged.</p>



    <div class="bg-red-50 border border-red-200 rounded-xl p-6 mt-4">

        <p class="text-red-700 font-semibold"><?php echo htmlspecialchars($errorMessage); ?></p>

        <div class="mt-4 text-sm flex justify-between items-center">

            <p class="text-gray-600"><strong>Reference ID:</strong></p>

            <p><?php echo htmlspecialchars($referenceId); ?></p>

            

        </div>

        <div class="mt-4 text-sm flex justify-between items-center">



        <p class="text-gray-600 mt-2"><strong>Amount:</strong></p>

        <p> <?php echo htmlspecialchars($formattedAmount); ?></p>

        </div>

    </div>

</div>



<script>

    function retryPayment() {

        window.location.href = '/checkout'; // Adjust to your checkout route

    }

</script>

</body>

</html>

