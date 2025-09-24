<?php

// Read POST body
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}

$filePath = __DIR__ . '/storage/paymentkeys.json';

// Load existing keys
$existing = [];
if (file_exists($filePath)) {
    $existing = json_decode(file_get_contents($filePath), true) ?: [];
}

$accountType = $data['type'] ?? null;

if ($accountType === 'stripe') {
    // Update stripe secret key
    $existing['stripe']['secret_key'] = $data['secret_key'] ?? $existing['stripe']['secret_key'] ?? '';

    // Update webhook secret separately (inside webhook object)
    if (!isset($existing['webhook'])) {
        $existing['webhook'] = [];
    }
    $existing['webhook']['webhook_secret'] = $data['webhook_secret'] ?? $existing['webhook']['webhook_secret'] ?? '';

} elseif ($accountType === 'paypal') {
    $existing['paypal']['client_id'] = $data['client_id'] ?? $existing['paypal']['client_id'] ?? '';
    $existing['paypal']['client_secret'] = $data['client_secret'] ?? $existing['paypal']['client_secret'] ?? '';
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid account type']);
    exit;
}

file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success', 'message' => 'Keys updated successfully']);
