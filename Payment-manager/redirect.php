<?php
// redirect.php
$paymentLinksPath = __DIR__ . '/storage/payment_links.json';

if (file_exists($paymentLinksPath)) {
    $paymentLinks = json_decode(file_get_contents($paymentLinksPath), true);
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        // Find the URL in our stored links
        foreach ($paymentLinks as $link) {
            if (strpos($link['short_url'], $id) !== false) {
                header("Location: " . $link['long_url']);
                exit;
            }
        }
    }
}

// If no match found, redirect to home or error page
header("Location: ./");
exit;
?>