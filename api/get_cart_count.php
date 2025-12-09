<?php
/**
 * Get Cart Count API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn() || !isCustomer()) {
    echo json_encode(['count' => 0]);
    exit;
}

$current_user = getCurrentUser();
$cart_id = getUserCart($current_user['id']);
$count = getCartItemsCount($cart_id);

echo json_encode(['count' => $count]);
?>
