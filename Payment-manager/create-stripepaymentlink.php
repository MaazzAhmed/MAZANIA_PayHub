<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;
use Stripe\Checkout\Session;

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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        $price_unit = $_POST['price_unit'] ?? 'USD';
        $price_amount = (int)$_POST['price_amount'] ?? 0;
        $product_id = $_POST['product_type'] ?? '';
        
        // Get product details from Stripe
        $product = \Stripe\Product::retrieve($product_id);
        
        // Create price
        $price_data = [
            'product' => $product_id,
            'unit_amount' => $price_amount * 100,
            'currency' => $price_unit,
        ];
        
        // Check if product is recurring
        if (strpos($product->name, 'recurring') !== false) {
            $price_data['recurring'] = ['interval' => 'month'];
        }
        
        $price = Price::create($price_data);
        
        // Create checkout session
        $domain = $_SERVER['HTTP_HOST'];
        $success_url = "https://$domain/success.php?session_id={CHECKOUT_SESSION_ID}";
        $cancel_url = "https://$domain/error.php?session_id={CHECKOUT_SESSION_ID}";
        
        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price' => $price->id,
                'quantity' => 1,
            ]],
            'mode' => strpos($product->name, 'recurring') !== false ? 'subscription' : 'payment',
            'success_url' => $success_url,
            'cancel_url' => $cancel_url,
        ]);
        
        // Generate short URL
        $long_url = $checkout_session->url;
        $tiny_url = shortenUrl($long_url);
        
        echo json_encode([
            'success' => true,
            'urlss' => $tiny_url,
            'checkout_url' => $long_url
        ]);
        exit;
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit;
    }
}

// Function to shorten URL using TinyURL
function shortenUrl($long_url) {
    $client = new Client();
    try {
        $response = $client->get('https://tinyurl.com/api-create.php', [
            'query' => ['url' => $long_url]
        ]);
        return $response->getBody()->getContents();
    } catch (Exception $e) {
        // If TinyURL fails, return original URL
        return $long_url;
    }
}

// Get all products for dropdown
try {
    $products = \Stripe\Product::all(['limit' => 100]);
} catch (Exception $e) {
    $products = [];
    $error = $e->getMessage();
}
?>
