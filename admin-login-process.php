<?php
/**
 * Admin Login Processing
 * Handles form submission from login.php
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin_auth.php';

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Verify CSRF token
if (!verifyCSRFFromRequest()) {
    setFlashMessage('Security token expired. Please try again.', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Get form inputs
$identifier = sanitizeInput($_POST['admin_username'] ?? '');
$password = $_POST['admin_password'] ?? '';

// Validate inputs
if (empty($identifier) || empty($password)) {
    setFlashMessage('Username/Email and password are required', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Attempt admin login
$admin = adminAttemptLogin($identifier, $password);
if (!$admin) {
    setFlashMessage('Invalid admin credentials', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Login successful - set admin session
loginAdmin($admin);
// Redirect based on normalized session role
$roleId = isset($_SESSION['admin_role_id']) ? intval($_SESSION['admin_role_id']) : 0;
if ($roleId === 1) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
} elseif ($roleId === 2) {
    header('Location: ' . SITE_URL . '/admin/editor.php');
} else {
    // Fallback
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
}
exit;

?>
