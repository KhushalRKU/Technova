<?php
/**
 * Get Wishlist Count API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['count' => 0]);
    exit;
}

$current_user = getCurrentUser();
$count = getWishlistCount($current_user['id']);

echo json_encode(['count' => $count]);
?>
