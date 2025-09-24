<?php
// Define paths
define('STORAGE_PATH', __DIR__ . '/../storage/app/');
define('PAYMENTS_FILE', STORAGE_PATH . 'payments.json');

// Get index from request
$index = $_GET['index'] ?? null;

if ($index === null) {
    die(json_encode(['error' => 'Index is required']));
}

// Get current data
$payments = file_exists(PAYMENTS_FILE) ? json_decode(file_get_contents(PAYMENTS_FILE), true) : [];

// Validate index
if (!isset($payments[$index])) {
    die(json_encode(['error' => 'Account not found']));
}

// Return the account data
die(json_encode($payments[$index]));