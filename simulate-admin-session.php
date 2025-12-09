<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/admin_auth.php';

$admin = adminAttemptLogin('admin', 'admin123');
if (!$admin) {
    echo "Login attempt failed\n";
    exit(1);
}

loginAdmin($admin);

echo "Session keys after login:\n";
print_r([ 'admin_id'=>($_SESSION['admin_id'] ?? null), 'admin_name'=>($_SESSION['admin_name'] ?? null), 'admin_email'=>($_SESSION['admin_email'] ?? null), 'admin_role_id'=>($_SESSION['admin_role_id'] ?? null), 'admin_role_raw'=>($_SESSION['admin_role_raw'] ?? null), 'is_admin'=>($_SESSION['is_admin'] ?? null) ]);

// Check helper functions
echo "isAdminLoggedIn: " . (isAdminLoggedIn() ? 'yes' : 'no') . "\n";
echo "isAdmin: " . (isAdmin() ? 'yes' : 'no') . "\n";
echo "isEditor: " . (isEditor() ? 'yes' : 'no') . "\n";

?>