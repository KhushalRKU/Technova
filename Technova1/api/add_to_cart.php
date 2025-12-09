<?php
/**
 * Add Product to Cart API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (!isLoggedIn() || !isCustomer()) {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Please login to continue']);
    exit;
}

// Get POST data
$product_id = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

if ($product_id <= 0 || $quantity <= 0) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

// Check if product exists and get its price
$stmt = $db->prepare("SELECT id, price, final_price, stock FROM products WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Product not found']);
    exit;
}

if ($product['stock'] < $quantity) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Insufficient stock available']);
    exit;
}

// Get user's cart
$cart_id = getUserCart($current_user['id']);

// Check if product already in cart
$stmt = $db->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
$stmt->bind_param("ii", $cart_id, $product_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    // Update quantity
    $new_quantity = $existing['quantity'] + $quantity;
    $stmt = $db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_quantity, $existing['id']);
} else {
    // Add new item
    $price = $product['final_price'] ?? $product['price'];
    $stmt = $db->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $cart_id, $product_id, $quantity, $price);
}

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'Product added to cart']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Error adding product to cart']);
}
?>
