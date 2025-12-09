<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

if (!verifyCSRFFromRequest()) {
    setFlashMessage('Security token expired. Please try again.', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$email = sanitizeEmail($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!$email || !$password) {
    setFlashMessage('Email and password are required', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$user = attemptLogin($email, $password);
if (!$user) {
    setFlashMessage('Invalid credentials or account disabled', 'danger');
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

loginUser($user);
if ($remember) setcookie('remember_email', $email, time() + 86400 * 30, '/');

// redirect to user dashboard
header('Location: ' . SITE_URL . '/user/index.php');
exit;
