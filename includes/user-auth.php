<?php
/**
 * User access control include
 * Use at top of user pages to require login
 */

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_user()
{
    if (empty($_SESSION['user_id'])) {
        // Redirect to login page with next parameter
        $next = $_SERVER['REQUEST_URI'] ?? '/user/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
}

/**
 * Optional helper: get current logged-in user info
 */
function current_user()
{
    if (empty($_SESSION['user_id'])) return null;
    return [
        'id' => $_SESSION['user_id'],
        'full_name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? ''
    ];
}
?>
