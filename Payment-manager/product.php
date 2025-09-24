<?php
require_once 'vendor/autoload.php';

// Stripe secret key
$keysPath = __DIR__ . '/storage/paymentkeys.json';
require_once('urlpath.php');
if (!file_exists($keysPath)) {
    die(json_encode(['success' => false, 'message' => 'Key file not found!']));
}

$keysJson = file_get_contents($keysPath);
$keys = json_decode($keysJson, true);
$stripeSecretKey = $keys['stripe']['secret_key'] ?? null;

if (!$stripeSecretKey) {
    die(json_encode(['success' => false, 'message' => 'Stripe key missing!']));
}

\Stripe\Stripe::setApiKey($stripeSecretKey);

// Define base constants at the top
// $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
// $baseUrl = $protocol . $_SERVER['HTTP_HOST'] . '/BD/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize response array
    $response = ['success' => false, 'message' => ''];
    
    try {
        // Collect form data
        $name = $_POST['productName'] ?? '';
        $description = $_POST['productDescription'] ?? '';
        $billing_type = $_POST['billingType'] ?? 'one-time';
        $billing_period = $_POST['billingPeriod'] ?? null;
        $custom_number = $_POST['customNumber'] ?? null;
        $custom_unit = $_POST['customUnit'] ?? null;
        $pricing_model = $_POST['pricingModel'] ?? 'fixed';
        $price_amount = isset($_POST['price']) ? (float)$_POST['price'] : null;
        $currency = $_POST['currency'] ?? 'USD';
        
        // Handle file upload
        $image_url = null;
        if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/products/';
            if (!file_exists($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    throw new Exception('Failed to create upload directory');
                }
            }
            
            $filename = uniqid() . '_' . basename($_FILES['productImage']['name']);
            $targetPath = $uploadDir . $filename;
            
            if (!move_uploaded_file($_FILES['productImage']['tmp_name'], $targetPath)) {
                throw new Exception('Failed to move uploaded file');
            }
            
            chmod($targetPath, 0644);
            // $image_url = $url . 'uploads/products/' . $filename;
$image_url = rtrim($url, '/') . '/uploads/products/' . $filename;
            
            // Verify URL is accessible
            $headers = @get_headers($image_url);
            if (!$headers || strpos($headers[0], '200') === false) {
                error_log("Image URL not accessible: " . $image_url);
                $image_url = null;
            }
        }
        
        // Process billing details
        $recurring_interval = null;
        $recurring_interval_count = 1;
        
        if ($billing_type === 'recurring') {
            if ($billing_period === 'custom' && $custom_number && $custom_unit) {
                $recurring_interval = $custom_unit;
                $recurring_interval_count = (int)$custom_number;
            } else {
                switch ($billing_period) {
                    case 'weekly': $recurring_interval = 'week'; break;
                    case 'monthly': $recurring_interval = 'month'; break;
                    case 'quarterly': 
                        $recurring_interval = 'month';
                        $recurring_interval_count = 3;
                        break;
                    case 'semi-annually':
                        $recurring_interval = 'month';
                        $recurring_interval_count = 6;
                        break;
                    case 'yearly': $recurring_interval = 'year'; break;
                }
            }
        }
        
        // Create product
        $productData = [
            'name' => $name,
            'description' => $description
        ];
        
        if ($image_url) {
            $productData['images'] = [$image_url];
        }
        
        $product = \Stripe\Product::create($productData);
        
        // Create price
        $priceData = [
            'product' => $product->id,
            'currency' => $currency
        ];
        
        if ($pricing_model === 'customer-chooses') {
            $priceData['custom_unit_amount'] = ['enabled' => true];
            $priceData['nickname'] = 'Customer chooses price';
        } else if ($price_amount !== null) {
            $priceData['unit_amount'] = $price_amount * 100;
        } else {
            throw new Exception('Price amount is required for fixed pricing');
        }
        
        if ($billing_type === 'recurring' && $recurring_interval) {
            $priceData['recurring'] = [
                'interval' => $recurring_interval,
                'interval_count' => $recurring_interval_count
            ];
        }
        
        \Stripe\Price::create($priceData);
        
        // Success response
        $response = [
            'success' => true,
            'message' => 'Product created successfully!',
            'product_id' => $product->id,
            'image_url' => $image_url
        ];
        
    } catch (\Stripe\Exception\ApiErrorException $e) {
        $response = [
            'success' => false,
            'message' => 'Stripe Error: ' . $e->getMessage(),
            'stripe_error' => $e->getJsonBody()
        ];
    } catch (Exception $e) {
        $response = [
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// If not a POST request, display the form
include 'add-product.php';
?>