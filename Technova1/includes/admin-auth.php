<?php
// Admin access control include (use at top of admin pages)
require_once __DIR__ . '/config.php';

// Redirect to combined login with next to admin area
function require_admin_or_editor()
{
    if (empty($_SESSION['admin_id']) || empty($_SESSION['is_admin_account'])) {
        $next = '/admin/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
    // check role
    $role = $_SESSION['role'] ?? '';
    if (!in_array(strtolower($role), ['admin', 'editor'], true)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Insufficient privileges.</p>';
        exit;
    }
}

function require_admin()
{
    if (empty($_SESSION['admin_id']) || empty($_SESSION['is_admin_account'])) {
        $next = '/admin/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
    $role = $_SESSION['role'] ?? '';
    if (strtolower($role) !== 'admin') {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Admin only area.</p>';
        exit;
    }
}

?>
