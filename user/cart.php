<?php
/**
 * Shopping Cart Page
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireCustomer();
$current_user = getCurrentUser();

// Get user's cart
$cart_id = getUserCart($current_user['id']);

// Get cart items
$cart_items = $db->query("SELECT ci.*, p.product_name, p.stock FROM cart_items ci LEFT JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = $cart_id ORDER BY ci.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['quantity'] * $item['price'];
}

$tax = $subtotal * 0.1; // 10% tax
$shipping = count($cart_items) > 0 ? 50 : 0; // Flat $50 shipping
$total = $subtotal + $tax + $shipping;

$page_title = 'Shopping Cart - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <h3 class="mb-4">Shopping Cart (<?php echo count($cart_items); ?> items)</h3>

            <?php if (empty($cart_items)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <h5>Your cart is empty</h5>
                    <p class="text-muted">Add some items to get started</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <?php foreach ($cart_items as $item): 
                        $product_images = $db->query("SELECT image_url FROM product_images WHERE product_id = {$item['product_id']} LIMIT 1")->fetch_assoc();
                        $image_url = $product_images ? PRODUCT_UPLOAD_URL . htmlspecialchars($product_images['image_url']) : SITE_URL . '/assets/images/no-image.jpg';
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        </div>
                        <div class="cart-item-details">
                            <h6 class="cart-item-name"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                            <div class="cart-item-price"><?php echo formatCurrency($item['price']); ?> x <?php echo $item['quantity']; ?> = <strong><?php echo formatCurrency($item['price'] * $item['quantity']); ?></strong></div>
                            <small class="text-muted">
                                <?php echo $item['stock'] > 0 ? 'In Stock (' . $item['stock'] . ')' : 'Out of Stock'; ?>
                            </small>
                        </div>
                        <div class="cart-item-actions">
                            <div class="quantity-selector" style="margin: 0;">
                                <button type="button" data-action="decrease" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" readonly>
                                <button type="button" data-action="increase" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                            </div>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex gap-2 mb-4">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                    <button class="btn btn-outline-danger" onclick="if(confirm('Clear entire cart?')) location.href='<?php echo SITE_URL; ?>/api/clear_cart.php'">
                        <i class="fas fa-trash"></i> Clear Cart
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5 class="mb-4">Order Summary</h5>

                <div class="summary-item">
                    <span>Subtotal</span>
                    <span><?php echo formatCurrency($subtotal); ?></span>
                </div>

                <div class="summary-item">
                    <span>Tax (10%)</span>
                    <span><?php echo formatCurrency($tax); ?></span>
                </div>

                <div class="summary-item">
                    <span>Shipping</span>
                    <span><?php echo $shipping > 0 ? formatCurrency($shipping) : 'FREE'; ?></span>
                </div>

                <div class="summary-item total">
                    <span>Total</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>

                <?php if (!empty($cart_items)): ?>
                <a href="<?php echo SITE_URL; ?>/user/checkout.php" class="btn btn-primary w-100 py-2 mt-4">
                    <i class="fas fa-arrow-right"></i> Proceed to Checkout
                </a>
                <?php endif; ?>

                <!-- Info Box -->
                <div class="alert alert-info mt-4 mb-0" role="alert">
                    <small>
                        <i class="fas fa-info-circle"></i>
                        Free shipping on orders over ₹50
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
