<?php
/**
 * Add Product to Wishlist API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Please login to continue']);
    exit;
}

$current_user = getCurrentUser();
$product_id = (int)($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid product']);
    exit;
}

// Check if product exists
$stmt = $db->prepare("SELECT id FROM products WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();

if ($stmt->get_result()->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Product not found']);
    exit;
}

// Check if already in wishlist
$stmt = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $current_user['id'], $product_id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Product already in wishlist']);
    exit;
}

// Add to wishlist
$stmt = $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
$stmt->bind_param("ii", $current_user['id'], $product_id);

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'Added to wishlist']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Error adding to wishlist']);
}
?>
