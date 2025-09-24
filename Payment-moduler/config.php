<?php
define('STORAGE_PATH', __DIR__ . '/storage/app/');
define('PAYMENTS_FILE', STORAGE_PATH . 'payments.json');
function getPaymentsData()
{
    if (file_exists(PAYMENTS_FILE)) {
        $json = file_get_contents(PAYMENTS_FILE);
        return json_decode($json, true) ?: [];
    }
    return [];
}
?>