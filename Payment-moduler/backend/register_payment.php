<?php
session_start();
date_default_timezone_set('Asia/Karachi');

// Get the raw POST data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validate input
$errors = [];
if (empty($data['name'])) $errors[] = "Module name is required";
if (empty($data['type'])) $errors[] = "Module type is required";
if (empty($data['link'])) $errors[] = "Module link is required";

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Define storage path
$storagePath = __DIR__ . '/../storage/app/';
if (!file_exists($storagePath)) {
    mkdir($storagePath, 0777, true);
}
$paymentsFile = $storagePath . 'payments.json';

// Load existing payments
$modules = file_exists($paymentsFile) 
    ? json_decode(file_get_contents($paymentsFile), true) 
    : [];

// Check if module with same name already exists
foreach ($modules as $module) {
    if ($module['name'] === $data['name']) {
        echo json_encode(['success' => false, 'errors' => ['Module with this name already exists']]);
        exit;
    }
}

// Add new module
$newModule = [
    'name' => $data['name'],
    'type' => $data['type'],
    'link' => $data['link'],
    'registered_at' => date('d-m-Y h:i A')
];

$modules[] = $newModule;
file_put_contents($paymentsFile, json_encode($modules, JSON_PRETTY_PRINT));

echo json_encode(['success' => true, 'message' => 'Module registered successfully!']);