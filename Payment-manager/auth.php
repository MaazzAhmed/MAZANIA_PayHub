<?php
if (!isset($_SESSION['role'])) {
    session_write_close(); // ✅ release lock
    die("Unauthorized. Please login via secure link.");
}
session_write_close(); // ✅ always close after reading
?>
