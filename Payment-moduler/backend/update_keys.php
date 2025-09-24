<?php
// update_keys.php

// Set the path to your keys.json file
$keysFilePath = '../storage/app/keys.json';

// Function to read current keys
function getCurrentKeys($filePath) {
    if (file_exists($filePath)) {
        $jsonContent = file_get_contents($filePath);
        return json_decode($jsonContent, true);
    }
    return ['admin' => '', 'user' => ''];
}

// Function to update keys
function updateKeys($filePath, $adminKey, $userKey) {
    $keys = [
        'admin' => $adminKey,
        'user' => $userKey
    ];
    
    $result = file_put_contents($filePath, json_encode($keys, JSON_PRETTY_PRINT));
    return $result !== false;
}

// Handle AJAX request for getting current keys
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json');
    echo json_encode(getCurrentKeys($keysFilePath));
    exit();
}

// Handle form submission for updating keys
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    try {
        $adminKey = $_POST['adminKey'] ?? '';
        $userKey = $_POST['userKey'] ?? '';
        
        if (empty($adminKey) || empty($userKey)) {
            throw new Exception('Both admin and user keys are required');
        }
        
        if (updateKeys($keysFilePath, $adminKey, $userKey)) {
            $response['success'] = true;
            $response['message'] = 'Keys updated successfully';
        } else {
            throw new Exception('Failed to update keys file');
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}