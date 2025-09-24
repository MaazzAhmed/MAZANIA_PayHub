<?php
header('Content-Type: application/json');

$filePath = __DIR__ . '/storage/paymentkeys.json';

if (!file_exists($filePath)) {
    echo json_encode(['error' => 'File not found']);
    exit;
}

$json = file_get_contents($filePath);
echo $json;
