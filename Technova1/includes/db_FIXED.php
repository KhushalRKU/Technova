<?php
/**
 * Database Connection (FIXED VERSION)
 * Simple mysqli wrapper for Technova
 * Works on both localhost and Linux servers
 */

require_once __DIR__ . '/config.php';

// Create mysqli connection
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($db->connect_errno) {
    http_response_code(500);
    error_log('DB Connect Error: ' . $db->connect_error);
    die('Database connection failed. Please contact support.');
}

// Set charset to UTF-8 for all operations
$db->set_charset(DB_CHARSET);

// Enable automatic reconnection for long-running processes
$db->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

// Make $db globally available
global $db;

?>
