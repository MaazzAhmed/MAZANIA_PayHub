<?php
// Define paths
define('STORAGE_PATH', __DIR__ . '/../storage/app/');
define('PAYMENTS_FILE', STORAGE_PATH . 'payments.json');

// Get the data
$data = json_decode(file_get_contents('php://input'), true);
$index = $data['index'] ?? null;

if ($index === null) {
    die(json_encode(['success' => false, 'message' => 'Index is required']));
}

// Get current data
$payments = file_exists(PAYMENTS_FILE) ? json_decode(file_get_contents(PAYMENTS_FILE), true) : [];

// Validate index
if (!isset($payments[$index])) {
    die(json_encode(['success' => false, 'message' => 'Account not found']));
}

// Update the account data
$payments[$index]['name'] = $data['name'];
$payments[$index]['link'] = $data['link'];

// Save back to file
if (file_put_contents(PAYMENTS_FILE, json_encode($payments, JSON_PRETTY_PRINT))) {
    die(json_encode(['success' => true]));
} else {
    die(json_encode(['success' => false, 'message' => 'Failed to save data']));
}