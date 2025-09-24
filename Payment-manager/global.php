<?php
session_start();
require_once('urlpath.php');

// Setup error logging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');
ini_set('display_errors', 0); // disable PHP default display

// Custom error handler
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $msg = "PHP Error: [$errno] $errstr in $errfile on line $errline";
    error_log($msg);
    echo "<b>Error:</b> $errstr (Line: $errline) <br>";
    return true; // prevent default PHP handler
});

set_exception_handler(function ($exception) {
    $msg = "Uncaught Exception: " . $exception->getMessage();
    error_log($msg);
    echo "<b>Exception:</b> " . htmlspecialchars($exception->getMessage()) . "<br>";
});

// 1. Get the key from query string
$basePath = dirname($_SERVER['PHP_SELF']);

if (!isset($_GET['key'])) {
    $msg = "Access denied: key not provided.";
    error_log($msg);
    // echo $msg;
    // ✅ unlock session before exit
    session_write_close();
        header("Location: access-denied.php");

    exit;
}

$key = trim($_GET['key']);

// 2. Call Modular API to verify the key using cURL (faster & reliable)
$apiUrl = "$urlApi/verify-key.php?key=" . urlencode($key);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,   // max 5 seconds
    CURLOPT_CONNECTTIMEOUT => 3, // connection timeout
    CURLOPT_FAILONERROR => false
]);

$response = curl_exec($ch);

if ($response === false) {
    $curlErr = curl_error($ch);
    $msg = "API request failed: $curlErr | URL: $apiUrl";
    error_log($msg);
    echo $msg;
    curl_close($ch);
    session_write_close(); // ✅ unlock session
    exit;
}
curl_close($ch);

$data = json_decode($response, true);

// 3. Check response
if (isset($data['status']) && $data['status'] === 'success') {
    $_SESSION['role'] = $data['role'];
    session_write_close(); // ✅ unlock session once role is saved
} else {
    $errMsg = $data['message'] ?? "Unknown error or empty response";
    $msg = "API verification failed: $errMsg | Response: $response";
    error_log($msg);
    session_write_close(); // ✅ unlock before exit
    header("Location: access-denied.php");

    exit;
}

// 4. Get values from URL
$module = $_GET['module'] ?? '';

// Store module in session (only if it’s provided)
if (!empty($module)) {
    $_SESSION['module'] = $module;
}

// If GET is empty, try to load from session
if (empty($module) && isset($_SESSION['module'])) {
    $module = $_SESSION['module'];
}

// ✅ unlock session at end
session_write_close();
