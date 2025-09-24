<?php
// verify-key.php

header("Content-Type: application/json");

// Get key from query string
$key = isset($_GET['key']) ? $_GET['key'] : null;

if (!$key) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'No key provided'
    ]);
    exit;
}

try {
    // Load keys.json
    $keysFile = __DIR__ . "/storage/app/keys.json";
    if (!file_exists($keysFile)) {
        throw new Exception("keys.json file not found");
    }

    $validKeys = json_decode(file_get_contents($keysFile), true);

    // Decrypt key
    $step1 = base64_decode($key);
    $step2 = substr($step1, 0, -6); // Remove 'XYZ123'
    $step3 = strrev($step2); // Reverse
    $originalKey = base64_decode($step3);

    if ($originalKey === $validKeys['admin']) {
        echo json_encode(['status' => 'success', 'role' => 'admin']);
        exit;
    }

    if ($originalKey === $validKeys['user']) {
        echo json_encode(['status' => 'success', 'role' => 'user']);
        exit;
    }

    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid key'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid decryption'
    ]);
}
