<?php
require_once __DIR__ . "/payments-backend.php";

// AJAX action trigger karo
if (!isset($_GET['action'])) {
    $_GET['action'] = 'status_refresh';
}
