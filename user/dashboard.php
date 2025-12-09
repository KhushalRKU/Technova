<?php
/**
 * User Dashboard
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireCustomer();
$current_user = getCurrentUser();

// Get user stats
$total_orders = $db->query("SELECT COUNT(*) as count FROM orders WHERE user_id = {$current_user['id']}")->fetch_assoc()['count'];
$total_spent = $db->query("SELECT SUM(final_amount) as total FROM orders WHERE user_id = {$current_user['id']} AND status != 'cancelled'")->fetch_assoc()['total'] ?? 0;
$wishlist_count = getWishlistCount($current_user['id']);

// Get cart
$cart_id = getUserCart($current_user['id']);
$cart_count = getCartItemsCount($cart_id);

$page_title = 'My Dashboard - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dashboard-sidebar">
                <ul class="sidebar-menu">
                    <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/profile.php">
                        <i class="fas fa-user"></i> Edit Profile
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/orders.php">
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
            <!-- Welcome Card -->
            <div class="dashboard-card bg-primary text-white">
                <h3>Welcome, <?php echo htmlspecialchars($current_user['first_name']); ?>! 👋</h3>
                <p class="mb-0">Email: <?php echo htmlspecialchars($current_user['email']); ?></p>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mt-3">
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="text-center">
                            <i class="fas fa-shopping-bag" style="font-size: 2rem; color: var(--primary-color);"></i>
                            <h4 class="mt-3"><?php echo $total_orders; ?></h4>
                            <p class="text-muted mb-0">Total Orders</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="text-center">
                            <i class="fas fa-dollar-sign" style="font-size: 2rem; color: var(--accent-color);"></i>
                            <h4 class="mt-3"><?php echo formatCurrency($total_spent); ?></h4>
                            <p class="text-muted mb-0">Total Spent</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="text-center">
                            <i class="fas fa-heart" style="font-size: 2rem; color: #e74c3c;"></i>
                            <h4 class="mt-3"><?php echo $wishlist_count; ?></h4>
                            <p class="text-muted mb-0">Wishlisted</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="text-center">
                            <i class="fas fa-shopping-cart" style="font-size: 2rem; color: #f39c12;"></i>
                            <h4 class="mt-3"><?php echo $cart_count; ?></h4>
                            <p class="text-muted mb-0">In Cart</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="dashboard-card mt-4">
                <h5 class="mb-3">Recent Orders</h5>
                <?php 
                $orders = $db->query("SELECT * FROM orders WHERE user_id = {$current_user['id']} ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
                
                if (!empty($orders)):
                ?>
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
                                    <a href="<?php echo SITE_URL; ?>/user/orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Start Shopping</a>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card mt-4">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search"></i> Continue Shopping
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="<?php echo SITE_URL; ?>/user/wishlist.php" class="btn btn-outline-danger w-100">
                            <i class="fas fa-heart"></i> View Wishlist
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
