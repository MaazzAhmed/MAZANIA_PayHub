<?php
// Simple delete script without middleware

// Define paths
define('STORAGE_PATH', __DIR__ . '/../storage/app/');
define('PAYMENTS_FILE', STORAGE_PATH . 'payments.json');
define('DELETE_KEY_FILE', STORAGE_PATH . 'deletekey.json');

// Get the index to delete
$index = $_POST['index'] ?? null;
$providedKey = $_POST['delete_key'] ?? null;

if ($index === null) {
    die(json_encode(['success' => false, 'message' => 'Index is required']));
}

// Load delete key
if (!file_exists(DELETE_KEY_FILE)) {
    die(json_encode(['success' => false, 'message' => 'Delete key file missing']));
}

$deleteKeyData = json_decode(file_get_contents(DELETE_KEY_FILE), true);
$storedKey = $deleteKeyData['delete_key'] ?? null;

// Validate delete key
if ($providedKey === null || $storedKey === null || $providedKey !== $storedKey) {
    die(json_encode(['success' => false, 'message' => 'Invalid delete key']));
}

// Get current data
$payments = file_exists(PAYMENTS_FILE) ? json_decode(file_get_contents(PAYMENTS_FILE), true) : [];

// Validate index
if (!isset($payments[$index])) {
    die(json_encode(['success' => false, 'message' => 'Account not found']));
}

// Remove the account
array_splice($payments, $index, 1);

// Save back to file
if (file_put_contents(PAYMENTS_FILE, json_encode($payments, JSON_PRETTY_PRINT))) {
    die(json_encode(['success' => true]));
} else {
    die(json_encode(['success' => false, 'message' => 'Failed to save data']));
}
