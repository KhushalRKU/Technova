<?php
// Admin Brands Placeholder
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

requireAdminOrEditor();

$brands = $db->query("SELECT * FROM brands ORDER BY brand_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Brands - Admin - Technova';
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2 class="mb-0">Brands Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#brandModal">
            <i class="fas fa-plus"></i> Add Brand
        </button>
    </div>

    <div class="data-table mt-4">
        <table class="table">
            <thead>
                <tr>
                    <th>Brand Name</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($brands as $brand): 
                    $count = $db->query("SELECT COUNT(*) as cnt FROM products WHERE brand_id = {$brand['id']}")->fetch_assoc()['cnt'];
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($brand['brand_name']); ?></td>
                    <td><span class="badge bg-info"><?php echo $count; ?></span></td>
                    <td><span class="badge bg-<?php echo $brand['is_active'] ? 'success' : 'secondary'; ?>">
                        <?php echo $brand['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span></td>
                    <td>
                        <button class="btn btn-sm btn-primary">Edit</button>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
