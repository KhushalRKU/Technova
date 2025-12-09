<?php
/**
 * Admin Dashboard
 */

// Resolve includes path robustly to avoid include failures on different setups
$projectRoot = realpath(__DIR__ . '/..'); // Technova1 folder
$configPath = $projectRoot ? $projectRoot . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'config.php' : __DIR__ . '/../../includes/config.php';
if (!file_exists($configPath)) {
    // fallback: try relative path and normalized realpath
    $alt = realpath(__DIR__ . '/../../includes/config.php');
    if ($alt && file_exists($alt)) {
        $configPath = $alt;
    } else {
        http_response_code(500);
        echo "<h3>Configuration file not found.</h3>\n";
        echo "<p>Looked for: " . htmlspecialchars($configPath) . "</p>\n";
        echo "<p>Please ensure <code>includes/config.php</code> exists under the project root.</p>\n";
        exit;
    }
}

require_once $configPath;

require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'database.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'functions.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'auth.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'admin_auth.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'admin-auth.php';

// Ensure this page is accessible to admins only
requireAdmin();

// Prefer admin session info on admin pages
$current_user = getCurrentAdmin() ?? getCurrentUser();

// Get statistics
$total_products = $db->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_users = $db->query("SELECT COUNT(*) as count FROM users WHERE role_id = 3")->fetch_assoc()['count'];
$total_orders = $db->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_revenue = $db->query("SELECT SUM(final_amount) as total FROM orders WHERE status != 'cancelled'")->fetch_assoc()['total'] ?? 0;

// Top products
$top_products = $db->query("SELECT product_name, total_reviews, rating FROM products ORDER BY total_reviews DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Recent orders
$recent_orders = $db->query("SELECT o.id, o.order_number, u.first_name, u.last_name, o.final_amount, o.status, o.created_at FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin Dashboard - Technova';
// Include header from the same includes directory resolved earlier
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <!-- Welcome Header -->
    <div class="admin-header">
        <div>
            <?php
$displayName = $current_user['first_name'] ?? $current_user['name'] ?? $current_user['username'] ?? 'User';
?>
<h2 class="mb-0">Welcome, <?php echo htmlspecialchars($displayName); ?>!</h2>
            <p class="mb-0 mt-2">Admin Dashboard</p>
        </div>
        <div>
            <small><?php echo date('F d, Y'); ?></small>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-box" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h4><?php echo number_format($total_products); ?></h4>
            <p>Total Products</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-users" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h4><?php echo number_format($total_users); ?></h4>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-shopping-bag" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h4><?php echo number_format($total_orders); ?></h4>
            <p>Total Orders</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-dollar-sign" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h4><?php echo formatCurrency($total_revenue); ?></h4>
            <p>Total Revenue</p>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo SITE_URL; ?>/admin/orders.php?id=<?php echo $order['id']; ?>" class="text-primary text-decoration-none">
                                            #<?php echo htmlspecialchars($order['order_number']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                                    <td><strong><?php echo formatCurrency($order['final_amount']); ?></strong></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $order['status'] === 'delivered' ? 'success' : 
                                                 ($order['status'] === 'shipped' ? 'info' : 
                                                  ($order['status'] === 'cancelled' ? 'danger' : 'warning')); 
                                        ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($order['created_at']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0">Top Products</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($top_products as $product): ?>
                    <div class="mb-3 pb-3 border-bottom">
                        <h6 class="mb-1"><?php echo truncateText(htmlspecialchars($product['product_name']), 40); ?></h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?php echo $product['total_reviews']; ?> reviews</small>
                            <div class="text-warning">
                                <small><?php echo $product['rating']; ?>/5 ⭐</small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mt-4">
        <div class="col-lg-12">
            <h5 class="mb-3">Quick Actions</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-primary w-100 h-100">
                        <div class="py-3">
                            <i class="fas fa-box" style="font-size: 1.5rem;"></i>
                            <p class="mt-2 mb-0">Manage Products</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="btn btn-primary w-100 h-100">
                        <div class="py-3">
                            <i class="fas fa-list" style="font-size: 1.5rem;"></i>
                            <p class="mt-2 mb-0">Categories</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-primary w-100 h-100">
                        <div class="py-3">
                            <i class="fas fa-shopping-bag" style="font-size: 1.5rem;"></i>
                            <p class="mt-2 mb-0">Orders</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="<?php echo SITE_URL; ?>/admin/users.php" class="btn btn-primary w-100 h-100">
                        <div class="py-3">
                            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                            <p class="mt-2 mb-0">Users</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
