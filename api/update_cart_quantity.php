<?php
/**
 * Update Cart Quantity API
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

$cart_item_id = (int)($_POST['cart_item_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);

if ($cart_item_id <= 0 || $quantity < 0) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid data']);
    exit;
}

if ($quantity === 0) {
    $stmt = $db->prepare("DELETE FROM cart_items WHERE id = ?");
    $stmt->bind_param("i", $cart_item_id);
} else {
    $stmt = $db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $cart_item_id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'Updated successfully']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Error updating quantity']);
}
?>
