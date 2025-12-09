<?php
/**
 * Database connection (simple mysqli wrapper)
 */
require_once __DIR__ . '/config.php';

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_errno) {
    error_log('DB Connect Error: ' . $db->connect_error);
    // On production you might want to show a friendly error page
    die('Database connection failed. Check error log.');
}
$db->set_charset('utf8mb4');

// expose $db for includes
global $db;
?>
