<?php
// Test authentication system
session_start();
require_once 'includes/config.php';
require_once 'includes/admin_auth.php';

echo "=== Admin Authentication Test ===\n\n";

// Test 1: Check database connection
$db = getAdminDB();
if ($db) {
    echo "✓ Database connection successful\n";
    echo "  Host: " . DB_HOST . "\n";
    echo "  Database: " . DB_NAME . "\n";
} else {
    echo "✗ Database connection failed\n";
    exit;
}

// Test 2: Check admin records in database
echo "\n=== Admin Records ===\n";
$result = $db->query("SELECT id, name, email, username, role_id, LENGTH(password) as pass_len FROM admins");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Name: {$row['name']}, Email: {$row['email']}, Username: {$row['username']}, Role: {$row['role_id']}, Pass Length: {$row['pass_len']}\n";
    }
} else {
    echo "✗ Error querying admins: " . $db->error . "\n";
}

// Test 3: Test admin login attempt
echo "\n=== Testing adminAttemptLogin() ===\n";

// Test with admin username
echo "\nAttempt 1: Admin login with username 'admin' and password 'admin123'\n";
$result = adminAttemptLogin('admin', 'admin123');
if ($result) {
    echo "✓ Login successful. Admin data:\n";
    print_r($result);
} else {
    echo "✗ Login failed\n";
}

// Test with admin email
echo "\nAttempt 2: Admin login with email 'admin@technova.com' and password 'admin123'\n";
$result = adminAttemptLogin('admin@technova.com', 'admin123');
if ($result) {
    echo "✓ Login successful. Admin data:\n";
    print_r($result);
} else {
    echo "✗ Login failed\n";
}

// Test 4: Test with editor
echo "\nAttempt 3: Editor login with username 'editor' and password 'editor123'\n";
$result = adminAttemptLogin('editor', 'editor123');
if ($result) {
    echo "✓ Login successful. Admin data:\n";
    print_r($result);
} else {
    echo "✗ Login failed\n";
}

// Test 5: Test with wrong password
echo "\nAttempt 4: Admin login with correct username but wrong password\n";
$result = adminAttemptLogin('admin', 'wrongpassword');
if ($result) {
    echo "✓ Login successful (unexpected)\n";
} else {
    echo "✓ Login correctly rejected (expected)\n";
}

echo "\n=== Test Complete ===\n";
?>
