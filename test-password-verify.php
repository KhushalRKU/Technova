<?php
// Detailed password verification test
require_once 'includes/config.php';

// Create a database connection
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) {
    die('Database Connection Failed: ' . $db->connect_error);
}

echo "=== Password Verification Debug ===\n\n";

// Get admin record
$sql = "SELECT id, username, password FROM admins WHERE username='admin' LIMIT 1";
$result = $db->query($sql);

if ($row = $result->fetch_assoc()) {
    echo "Admin record found:\n";
    echo "  ID: {$row['id']}\n";
    echo "  Username: {$row['username']}\n";
    echo "  Password hash: {$row['password']}\n";
    echo "  Password length: " . strlen($row['password']) . "\n";
    echo "  Password starts with: " . substr($row['password'], 0, 10) . "\n";
    
    // Test password verification
    echo "\n=== Testing password_verify() ===\n";
    
    $test_passwords = [
        'admin123',
        'admin123 ',
        ' admin123',
        'admin',
        'wrongpass'
    ];
    
    foreach ($test_passwords as $pwd) {
        $result = password_verify($pwd, $row['password']);
        echo "password_verify('{$pwd}', hash): " . ($result ? "TRUE ✓" : "FALSE ✗") . "\n";
    }
    
    // Test known bcrypt hash
    echo "\n=== Testing with known bcrypt hash ===\n";
    $known_hash = '$2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm';
    echo "Known hash: {$known_hash}\n";
    echo "password_verify('admin123', known_hash): " . (password_verify('admin123', $known_hash) ? "TRUE ✓" : "FALSE ✗") . "\n";
    
} else {
    echo "Admin record not found!\n";
}

$db->close();
?>
