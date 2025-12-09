<?php
// Admin Orders Placeholder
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

requireAdmin();

$orders = $db->query("SELECT o.*, u.first_name, u.last_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Orders - Admin - Technova';
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2 class="mb-0">Orders Management</h2>
    </div>

    <div class="data-table mt-4">
        <table class="table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                    <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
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
                    <td><?php echo ucfirst($order['payment_status']); ?></td>
                    <td><?php echo formatDate($order['created_at']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary">View</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
