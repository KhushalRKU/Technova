<?php
/**
 * User Login Processing
 * Handles form submission from login.php
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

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
$email = sanitizeEmail($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($email) || empty($password)) {
    setFlashMessage('Email and password are required', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

if (!validateEmail($email)) {
    setFlashMessage('Invalid email format', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Attempt login
$user = attemptUserLogin($email, $password);
if (!$user) {
    setFlashMessage('Invalid email or password', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Login successful - set session
loginUser($user);

// Redirect to user dashboard
header('Location: ' . SITE_URL . '/user/dashboard.php');
exit;

?>
