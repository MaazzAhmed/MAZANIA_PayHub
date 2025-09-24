<?php

require_once 'vendor/autoload.php'; // If using composer for stripe/stripe-php



use Stripe\Stripe;

use Stripe\Checkout\Session;

use Stripe\Product;





// Stripe secret key

$keysPath = __DIR__ . '/storage/paymentkeys.json';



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



// Use the Stripe key

\Stripe\Stripe::setApiKey($stripeSecretKey);







Stripe::setApiKey($stripeSecretKey);



$session_id = $_GET['session_id'] ?? '';


function safeRetrieveSession($session_id, $maxRetries = 5) {
    $attempt = 0;
    $delay = 300000; // 300ms

    while ($attempt < $maxRetries) {
        try {
            return \Stripe\Checkout\Session::retrieve($session_id);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            $code = $e->getError() ? $e->getError()->code : null;
            if ($code === 'lock_timeout' || $e->getHttpStatus() == 429) {
                usleep($delay);
                $delay *= 2;
                $attempt++;
                continue;
            }
            throw $e;
        }
    }
    throw new Exception("Could not retrieve session after {$maxRetries} retries.");
}
try {
$session = safeRetrieveSession($session_id);

    // $session = Session::retrieve($session_id);

    $line_items = Session::allLineItems($session_id, ['limit' => 1]);

    $product = Product::retrieve($line_items->data[0]->price->product);

    

    $customer_name = $session->customer_details->name ?? 'Customer';

    $customer_email = $session->customer_details->email ?? '';

    $amount_paid = $session->amount_total / 100;

    $currency = strtoupper($session->currency);

    $date = date('Y-m-d H:i:s', $session->created);

    $payment_id = $session->payment_intent ?? $session->subscription ?? '';

    

} catch (Exception $e) {

    $error = $e->getMessage();

    header("Location: error.php");

    exit;

}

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

        @keyframes fadeInUp {

            from {

                opacity: 0;

                transform: translateY(30px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }

        .fade-in-up {

            animation: fadeInUp 0.6s ease-out forwards;

        }

        .delay-1 { animation-delay: 0.3s; }

        .delay-2 { animation-delay: 0.6s; }

        .checkmark {

            display: inline-block;

            width: 22px;

            height: 22px;

            transform: rotate(45deg);

        }

        .checkmark_circle {

            position: absolute;

            width: 22px;

            height: 22px;

            background-color: white;

            border-radius: 11px;

            left: 0;

            top: 0;

        }

        .checkmark_stem {

            position: absolute;

            width: 3px;

            height: 12px;

            background-color: white;

            left: 11px;

            top: 6px;

        }

        .checkmark_kick {

            position: absolute;

            width: 6px;

            height: 3px;

            background-color: white;

            left: 6px;

            top: 15px;

        }

    </style>

</head>

<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">

        <!-- Animated Checkmark -->

        <div class="mb-6">

            <div class="w-20 h-20 bg-green-500 rounded-full mx-auto flex items-center justify-center">

                <div class="checkmark">

                    <div class="checkmark_circle"></div>

                    <div class="checkmark_stem"></div>

                    <div class="checkmark_kick"></div>

                </div>

            </div>

        </div>

        

        <!-- Success Message -->

        <div class="opacity-0 fade-in-up delay-1">

            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h1>

            <p class="text-gray-600 mb-8">Your transaction has been completed successfully.</p>

        </div>

        

        <!-- Payment Details -->

        <div class="opacity-0 fade-in-up delay-2 bg-gray-50 rounded-xl p-6 space-y-4">

            <!-- Amount -->

            <div class="flex justify-between items-center">

                <span class="text-gray-600 font-medium">Amount Paid</span>

                <span id="amount" class="text-2xl font-bold text-green-600"><?= $currency ?> <?= number_format($amount_paid, 2) ?></span>

            </div>

            <?php 

            // if($customer_name == '')

            ?>

            <!-- User Info (Conditional) -->

            <div id="userInfo" class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Customer</span>

                <span id="customerDisplay" class="text-gray-800 font-semibold"><?= htmlspecialchars($customer_name) ?></span>

            </div>

            <div id="userInfo" class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Customer Email</span>

                <span id="customerDisplay" class="text-gray-800 font-semibold"><?= htmlspecialchars($customer_email) ?></span>

            </div>

            

            <!-- Payment ID -->

            <div class="flex justify-between items-center border-t pt-4">

                <span class="text-gray-600 font-medium">Payment ID</span>

                <span id="paymentId" class="text-gray-800 font-mono text-sm bg-gray-200 px-2 py-1 rounded"><?= $payment_id ?></span>

            </div>

        </div>

    </div>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            // Animate elements on page load

            document.querySelectorAll('.fade-in-up').forEach(el => {

                el.style.opacity = 1;

            });

        });

    </script>

</body>

</html>