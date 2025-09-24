<?php
ob_start(); // ✅ sabse pehle, koi bhi output capture ho jaye
header('Content-Type: application/json');
require_once('global.php');
require_once('payments-backend.php');
ob_clean(); // ✅ buffer clear kar do, taake unwanted HTML/Comments na rahe

set_time_limit(60);
ignore_user_abort(true);

$status = getSyncStatus();
$lastSync = $status['last_sync'] ?? 0;
$now = time();

if ($now - $lastSync >= 30) { // 5 minutes
    setSyncStatus('running');

    $newCount = syncNewPayments();

    if ($newCount !== false) {
        setSyncStatus('completed', count(loadPaymentsFromJson(true)));
        echo json_encode(['message' => "Synced $newCount new payments"]);
    } else {
        setSyncStatus('error', null, 'Failed syncing payments');
        echo json_encode(['message' => 'Sync failed']);
    }
} else {
    echo json_encode(['message' => 'Not time yet']);
}
