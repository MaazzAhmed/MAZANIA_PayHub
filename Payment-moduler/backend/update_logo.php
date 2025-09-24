<?php
header('Content-Type: application/json');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['logo'])) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
    exit;
}

$file = $_FILES['logo'];

// Validate file
$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'];
$maxSize = 2 * 1024 * 1024; // 2MB

if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, JPG, GIF, SVG, and WebP are allowed.']);
    exit;
}

if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => 'File size exceeds 2MB limit']);
    exit;
}

// Set directory and file paths
$logoDirectory = 'assets/img';
$defaultLogoPath = $logoDirectory . '/mastermind-enterprises.png';

if (!file_exists($logoDirectory)) {
    mkdir($logoDirectory, 0755, true);
}

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $defaultLogoPath)) {
    echo json_encode([
        'success' => true,
        'message' => 'Logo updated successfully',
        'path' => $defaultLogoPath . '?t=' . time()
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save the uploaded file']);
}
?>