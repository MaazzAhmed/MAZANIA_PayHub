<?php 

// Detect protocol (http/https)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";

// Get domain and base path
$domain = $_SERVER['HTTP_HOST'];
$base_path = '/new-testing-moduler'; // Yahan Manager Ka Path Aega Jahan is Manager Ko Rakha Hai With Proper Folder and Accessable URL

// Create global base URL
define('BASE_URL', $protocol . $domain . $base_path);
$url = BASE_URL;



// Yahan Moduler Ka URL Ayega Jis Moduler Pr Add Kia Ho Is Ko

define('API_URL', 'https://mastermindsenterprises.com/BD-N/');
$urlApi = API_URL;
?>