<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

if (!verifyCSRFFromRequest()) {
    setFlashMessage('Security token expired. Please try again.', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$username = trim($_POST['admin_username'] ?? '');
$password = $_POST['admin_password'] ?? '';

if (!$username || !$password) {
    setFlashMessage('Username and password are required', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$admin = adminAttemptLogin($username, $password);
if (!$admin) {
    setFlashMessage('Invalid admin credentials', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// login as admin
loginAdmin($admin);

// redirect based on role
$role = strtolower($admin['role'] ?? 'editor');
if ($role === 'admin') {
    header('Location: ' . SITE_URL . '/admin/index.php');
} else {
    header('Location: ' . SITE_URL . '/admin/editor.php');
}
exit;
