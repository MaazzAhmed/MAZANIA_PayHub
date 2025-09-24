<?php

require_once 'vendor/autoload.php';



use Stripe\Stripe;

use Stripe\Checkout\Session;

use Stripe\PaymentIntent;

use Stripe\Exception\ApiErrorException;



// Stripe secret key

$keysPath = __DIR__ . '/storage/paymentkeys.json';



if (!file_exists($keysPath)) {

    die("Key file not found!");

}




$keysJson = file_get_contents($keysPath);
$keys = json_decode($keysJson, true);
$stripeSecretKey = $keys['stripe']['secret_key'] ?? null;

if (!$stripeSecretKey) {
    die("Stripe key missing!");
}

Stripe::setApiKey($stripeSecretKey);

$session_id = $_GET['session_id'] ?? '';
if (empty($session_id)) {
    die("Session ID is required");
}

$error_message = 'Payment was declined or cancelled';
$amount = 0;
$currency = 'USD';
$payment_intent = '';
$detailed_error = '';
$error_type = 'generic';

function safeRetrievePaymentIntent($piId, $maxRetries = 5) {
    $attempt = 0;
    $delay = 300000; // 300ms

    while ($attempt < $maxRetries) {
        try {
            return \Stripe\PaymentIntent::retrieve($piId);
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
    throw new Exception("Could not retrieve payment intent after {$maxRetries} retries.");
}

function safeRetrieveSession($sessionId, $maxRetries = 5) {
    $attempt = 0;
    $delay = 300000; // 300ms

    while ($attempt < $maxRetries) {
        try {
            return \Stripe\Checkout\Session::retrieve($sessionId);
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
    $amount = $session->amount_total ? ($session->amount_total / 100) : 0;
    $currency = strtoupper($session->currency ?? 'USD');
    $payment_intent = $session->payment_intent ?? '';
    
    // Get detailed payment intent information
    if ($payment_intent) {
        $intent = safeRetrievePaymentIntent($payment_intent);
        
        if (!empty($intent->last_payment_error)) {
            $detailed_error = $intent->last_payment_error->message ?? '';
            $error_code = $intent->last_payment_error->code ?? '';
            
            // Map Stripe error codes to user-friendly messages
            switch ($error_code) {
                case 'card_declined':
                    $error_type = 'card_declined';
                    $error_message = "Your card was declined by the bank";
                    break;
                case 'expired_card':
                    $error_type = 'expired_card';
                    $error_message = "Your card has expired";
                    break;
                case 'insufficient_funds':
                    $error_type = 'insufficient_funds';
                    $error_message = "Insufficient funds in your account";
                    break;
                case 'incorrect_cvc':
                    $error_type = 'incorrect_cvc';
                    $error_message = "Incorrect CVC code";
                    break;
                case 'incorrect_zip':
                    $error_type = 'incorrect_zip';
                    $error_message = "Incorrect ZIP code";
                    break;
                case 'processing_error':
                    $error_type = 'processing_error';
                    $error_message = "Processing error occurred";
                    break;
                default:
                    $error_message = $detailed_error ?: $error_message;
            }
        }
    }
} catch (ApiErrorException $e) {
    $error_body = $e->getJsonBody();
    $err = $error_body['error'] ?? [];
    $detailed_error = $err['message'] ?? $e->getMessage();
    
    // Handle specific API errors
    if (strpos($detailed_error, 'card_declined') !== false) {
        $error_type = 'card_declined';
        $error_message = "Your card was declined by the bank";
    }
} catch (Exception $e) {
    $detailed_error = $e->getMessage();
}


?>

<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">
<meta name="robots" content="noindex,nofollow">
    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="assets/style.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Payment Unsuccessful</title>



    <style>

        @keyframes errorShake {

            0%, 100% { transform: scale(0) rotate(0deg); opacity: 0; }

            20% { transform: scale(1.1) rotate(-5deg); opacity: 1; }

            40% { transform: scale(1.1) rotate(5deg); opacity: 1; }

            60% { transform: scale(1.1) rotate(-3deg); opacity: 1; }

            80% { transform: scale(1.1) rotate(3deg); opacity: 1; }

            90% { transform: scale(1) rotate(0deg); opacity: 1; }

        }

        @keyframes fadeInUp {

            from { opacity: 0; transform: translateY(30px); }

            to { opacity: 1; transform: translateY(0); }

        }

        .error-icon { animation: errorShake 1s ease-in-out; }

        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }

        .delay-1 { animation-delay: 0.3s; }

        .delay-2 { animation-delay: 0.6s; }

        .delay-3 { animation-delay: 0.9s; }

        

        /* Specific error type styling */

        .error-card_declined .error-icon { background-color: #ef4444; }

        .error-expired_card .error-icon { background-color: #f59e0b; }

        .error-insufficient_funds .error-icon { background-color: #6366f1; }

        .error-incorrect_cvc .error-icon { background-color: #ec4899; }

        .error-processing_error .error-icon { background-color: #14b8a6; }

    </style>

</head>



<body class="bg-gradient-to-br from-red-50 to-orange-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center error-<?= $error_type ?>">

        <!-- Animated Error Icon -->

        <div class="mb-6">

            <div class="w-20 h-20 bg-red-500 rounded-full mx-auto flex items-center justify-center error-icon">

                <div class="relative">

                    <!-- X mark -->

                    <div class="w-8 h-1 bg-white transform rotate-45 absolute"></div>

                    <div class="w-8 h-1 bg-white transform -rotate-45"></div>

                </div>

            </div>

        </div>



        <!-- Error Message -->

        <div class="opacity-0 fade-in-up delay-1">

            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Failed </h1>
            <br>

            <!--<p class="text-gray-600 mb-8"><?= htmlspecialchars($error_message) ?></p>-->

        </div>



        <!-- Error Details -->

        <div class="opacity-0 fade-in-up delay-2 bg-red-50 border border-red-200 rounded-xl p-6 space-y-4">

            <!-- Error Message -->

            <div class="text-left">

                <span class="text-red-600 font-medium text-sm">Error Details:</span>

                <p id="errorMessage" class="text-red-700 font-semibold mt-1"><?= htmlspecialchars($detailed_error ?: $error_message) ?></p>

            </div>



            <!-- Attempted Amount -->

            <div class="flex justify-between items-center border-t border-red-200 pt-4">

                <span class="text-gray-600 font-medium">Attempted Amount</span>

                <span id="amount" class="text-xl font-bold text-red-600"><?= $currency ?> <?= number_format($amount, 2) ?></span>

            </div>

            

            <!-- Transaction Reference -->

            <?php if ($payment_intent): ?>

            <div class="flex justify-between items-center border-t border-red-200 pt-4">

                <span class="text-gray-600 font-medium">Reference ID</span>

                <span class="text-gray-700 font-mono text-sm"><?= $payment_intent ?></span>

            </div>

            <?php endif; ?>

        </div>



        <!-- Solution Suggestions -->

        <div class="opacity-0 fade-in-up delay-3 mt-6 text-left text-sm text-gray-600">

          

            <ul class="list-disc pl-5 space-y-1">

                <?php if ($error_type === 'card_declined'): ?>
                
                  <h5 class="font-medium mb-2">Suggested solutions:</h5>

                    <li>Contact your bank for more information</li>

                    <li>Try a different payment method</li>

                    <li>Check if your card supports international payments</li>

                <?php elseif ($error_type === 'insufficient_funds'): ?>

                    <li>Check your account balance</li>

                    <li>Try a different payment method</li>

                    <li>Contact your bank to increase limits</li>

                <?php elseif ($error_type === 'expired_card'): ?>

                    <li>Check your card expiration date</li>

                    <li>Update your card information</li>

                    <li>Try a different payment method</li>

                

                <?php endif; ?>

            </ul>

        </div>



       

    </div>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            // Animate elements on page load

            document.querySelectorAll('.fade-in-up').forEach(el => {

                el.style.opacity = 1;

            });

            

            // Log error details for debugging

            console.log("Payment Error:", {

                errorType: "<?= $error_type ?>",

                message: "<?= addslashes($error_message) ?>",

                detailedError: "<?= addslashes($detailed_error) ?>",

                amount: <?= $amount ?>,

                currency: "<?= $currency ?>",

                paymentIntent: "<?= $payment_intent ?>"

            });

        });

    </script>

</body>

</html>