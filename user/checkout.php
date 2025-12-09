<?php
/**
 * Checkout Page
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireCustomer();
$current_user = getCurrentUser();

// Get user's cart
$cart_id = getUserCart($current_user['id']);
$cart_items = $db->query("SELECT ci.*, p.product_name FROM cart_items ci LEFT JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = $cart_id")->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    redirect(SITE_URL . '/user/cart.php');
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['quantity'] * $item['price'];
}

$tax = $subtotal * 0.1;
$shipping = 50;
$total = $subtotal + $tax + $shipping;

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFFromRequest()) {
        $error = 'Security token expired';
    } else {
        $shipping_address = sanitizeInput($_POST['shipping_address'] ?? '');
        $shipping_city = sanitizeInput($_POST['shipping_city'] ?? '');
        $shipping_state = sanitizeInput($_POST['shipping_state'] ?? '');
        $shipping_postal_code = sanitizeInput($_POST['shipping_postal_code'] ?? '');
        $shipping_country = sanitizeInput($_POST['shipping_country'] ?? '');
        $payment_method = sanitizeInput($_POST['payment_method'] ?? 'cod');

        if (!$shipping_address || !$shipping_city || !$shipping_state) {
            $error = 'Please fill in all address fields';
        } else {
            // Create order
            $order_number = generateOrderNumber();
            $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, total_amount, tax, discount_amount, shipping_cost, final_amount, status, payment_method, shipping_address, shipping_city, shipping_state, shipping_postal_code, shipping_country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $discount_amount = 0;
            $status = 'pending';
            
            $stmt->bind_param("isdddddsssssss", $current_user['id'], $order_number, $subtotal, $tax, $discount_amount, $shipping, $total, $status, $payment_method, $shipping_address, $shipping_city, $shipping_state, $shipping_postal_code, $shipping_country);
            
            if ($stmt->execute()) {
                $order_id = $db->lastInsertId();
                
                // Add order items
                foreach ($cart_items as $item) {
                    $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                    $item_total = $item['quantity'] * $item['price'];
                    $stmt->bind_param("iisidi", $order_id, $item['product_id'], $item['product_name'], $item['quantity'], $item['price'], $item_total);
                    $stmt->execute();
                }
                
                // Clear cart
                $db->query("DELETE FROM cart_items WHERE cart_id = $cart_id");
                
                setFlashMessage('Order placed successfully! Order #' . $order_number, 'success');
                redirect(SITE_URL . '/user/orders.php?id=' . $order_id);
            } else {
                $error = 'Error placing order';
            }
        }
    }
}

$page_title = 'Checkout - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Shipping Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Shipping Details</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php echo getCSRFField(); ?>

                        <div class="mb-3">
                            <label class="form-label">Shipping Address *</label>
                            <input type="text" class="form-control" name="shipping_address" 
                                   value="<?php echo htmlspecialchars($current_user['address'] ?? ''); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" class="form-control" name="shipping_city" 
                                           value="<?php echo htmlspecialchars($current_user['city'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">State *</label>
                                    <input type="text" class="form-control" name="shipping_state" 
                                           value="<?php echo htmlspecialchars($current_user['state'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" name="shipping_postal_code" 
                                           value="<?php echo htmlspecialchars($current_user['postal_code'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" class="form-control" name="shipping_country" 
                                           value="<?php echo htmlspecialchars($current_user['country'] ?? 'USA'); ?>">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">Payment Method</h5>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                            <label class="form-check-label" for="cod">
                                Cash on Delivery
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="card" id="card" disabled>
                            <label class="form-check-label" for="card">
                                Credit/Debit Card (Coming Soon)
                            </label>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-check"></i> Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="mb-2">Items (<?php echo count($cart_items); ?>)</h6>
                        <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <small><?php echo htmlspecialchars(truncateText($item['product_name'], 30)); ?></small>
                            <small><?php echo formatCurrency($item['quantity'] * $item['price']); ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <hr>

                    <div class="mb-2 d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <strong><?php echo formatCurrency($subtotal); ?></strong>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Tax (10%):</span>
                        <strong><?php echo formatCurrency($tax); ?></strong>
                    </div>
                    <div class="mb-3 d-flex justify-content-between">
                        <span>Shipping:</span>
                        <strong><?php echo formatCurrency($shipping); ?></strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <h6>Total:</h6>
                        <h6 class="text-primary"><?php echo formatCurrency($total); ?></h6>
                    </div>

                    <a href="<?php echo SITE_URL; ?>/user/cart.php" class="btn btn-outline-secondary btn-sm w-100">
                        Edit Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
