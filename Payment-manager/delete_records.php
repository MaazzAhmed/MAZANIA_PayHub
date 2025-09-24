<?php

$linksFile = __DIR__ . '/storage/payment_links.json';

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$indicesToDelete = $data['indices'] ?? [];

// Validate
if (empty($indicesToDelete)) {
    echo json_encode(['success' => false, 'message' => 'No records selected']);
    exit;
}

// Load existing records
$paymentLinks = [];
if (file_exists($linksFile)) {
    $jsonData = file_get_contents($linksFile);
    $paymentLinks = json_decode($jsonData, true) ?? [];
}

// Reverse to match UI order
$paymentLinks = array_reverse($paymentLinks);

// Delete selected
foreach ($indicesToDelete as $index) {
    if (isset($paymentLinks[$index])) {
        unset($paymentLinks[$index]);
    }
}

// Re-index and reverse back
$paymentLinks = array_values($paymentLinks);
$paymentLinks = array_reverse($paymentLinks);

// Check file writable
if (!is_writable($linksFile)) {
    echo json_encode(['success' => false, 'message' => 'File is not writable']);
    exit;
}

// Save updated file
file_put_contents($linksFile, json_encode($paymentLinks, JSON_PRETTY_PRINT));

// Optional log
// file_put_contents(__DIR__.'/log.txt', "Saved: " . json_encode($paymentLinks) . "\n", FILE_APPEND);

echo json_encode(['success' => true]);
