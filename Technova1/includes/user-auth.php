<?php
// User access control include (use at top of user pages)
require_once __DIR__ . '/config.php';

function require_user()
{
    if (empty($_SESSION['user_id'])) {
        $next = '/user/index.php';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
}

?>
