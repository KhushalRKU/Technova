<?php
/**
 * Remove from Wishlist API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Please login']);
    exit;
}

$current_user = getCurrentUser();
$product_id = (int)($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid product']);
    exit;
}

$stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $current_user['id'], $product_id);

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'Removed from wishlist']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Error removing from wishlist']);
}
?>
