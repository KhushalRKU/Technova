<?php
require_once __DIR__ . '/../includes/config.php';

// Clear admin session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['role']);
unset($_SESSION['admin_login_time']);
unset($_SESSION['is_admin_account']);

header('Location: ' . SITE_URL . '/login.php');
exit;
