<?php
// Admin access control include (use at top of admin pages)
require_once __DIR__ . '/config.php';

// Backwards-compatible admin access wrappers that use the unified session keys
function _extract_role_from_session()
{
    // prefer raw role if present
    $raw = $_SESSION['admin_role_raw'] ?? null;
    if ($raw !== null && $raw !== '') {
        return strtolower((string)$raw);
    }
    // fallback to numeric role id
    $rid = isset($_SESSION['admin_role_id']) ? intval($_SESSION['admin_role_id']) : 0;
    if ($rid === 1) return 'admin';
    if ($rid === 2) return 'editor';
    return '';
}

// Redirect to combined login with next to admin area
function require_admin_or_editor()
{
    if (empty($_SESSION['admin_id']) || empty($_SESSION['is_admin'])) {
        $next = '/admin/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
    // check role
    $role = _extract_role_from_session();
    if (!in_array($role, ['admin', 'editor'], true)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Insufficient privileges.</p>';
        exit;
    }
}

function require_admin()
{
    if (empty($_SESSION['admin_id']) || empty($_SESSION['is_admin'])) {
        $next = '/admin/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
    $role = _extract_role_from_session();
    if ($role !== 'admin') {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Admin only area.</p>';
        exit;
    }
}

?>
