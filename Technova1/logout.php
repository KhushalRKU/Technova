<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Logout user
logoutUser();

// Redirect to home
header('Location: ' . SITE_URL);
exit;
?>
