<?php
/**
 * User Orders Page
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireCustomer();
$current_user = getCurrentUser();

$order_id = (int)($_GET['id'] ?? 0);

// If viewing specific order
if ($order_id > 0) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $current_user['id']);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        redirect(SITE_URL . '/user/orders.php');
    }

    $order_items = $db->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);

    $page_title = 'Order Details - Technova';
    include __DIR__ . '/../../includes/header.php';
?>
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <h4 class="mb-4">Order Details</h4>
                    <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo formatDate($order['created_at']); ?></p>
                    <p><strong>Status:</strong> <span class="badge bg-<?php echo $order['status'] === 'delivered' ? 'success' : 'info'; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span></p>

                    <h5 class="mt-4 mb-3">Items</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo formatCurrency($item['unit_price']); ?></td>
                                <td><?php echo formatCurrency($item['total_price']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Order Summary</h5>
                        <p><strong>Subtotal:</strong> <?php echo formatCurrency($order['total_amount']); ?></p>
                        <p><strong>Discount:</strong> -<?php echo formatCurrency($order['discount_amount']); ?></p>
                        <p><strong>Shipping:</strong> <?php echo formatCurrency($order['shipping_cost']); ?></p>
                        <hr>
                        <h6><strong>Total:</strong> <?php echo formatCurrency($order['final_amount']); ?></h6>

                        <hr>
                        <h6 class="mb-2">Shipping Address</h6>
                        <p class="small mb-0"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                        <p class="small"><?php echo htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_state']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/user/orders.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>
<?php
} else {
    // Show all orders
    $orders = $db->query("SELECT * FROM orders WHERE user_id = {$current_user['id']} ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

    $page_title = 'My Orders - Technova';
    include __DIR__ . '/../../includes/header.php';
?>
    <div class="container my-5">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <ul class="sidebar-menu">
                        <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/profile.php">
                            <i class="fas fa-user"></i> Edit Profile
                        </a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/orders.php" class="active">
                            <i class="fas fa-shopping-bag"></i> Orders
                        </a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/wishlist.php">
                            <i class="fas fa-heart"></i> Wishlist
                        </a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                        </a></li>
                        <li><a href="<?php echo SITE_URL; ?>/logout.php" class="text-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="dashboard-card">
                    <h4 class="mb-4">My Orders (<?php echo count($orders); ?>)</h4>

                    <?php if (empty($orders)): ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="fas fa-shopping-bag" style="font-size: 3rem; margin-bottom: 15px;"></i>
                            <h5>No orders yet</h5>
                            <p class="text-muted">Start shopping to place your first order</p>
                            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Continue Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                        <td><?php echo formatDate($order['created_at']); ?></td>
                                        <td><?php echo formatCurrency($order['final_amount']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $order['status'] === 'delivered' ? 'success' : 
                                                     ($order['status'] === 'shipped' ? 'info' : 
                                                      ($order['status'] === 'cancelled' ? 'danger' : 'warning')); 
                                            ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo SITE_URL; ?>/user/orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php
}

include __DIR__ . '/../../includes/footer.php';
?>
