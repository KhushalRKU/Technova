<?php
// Admin Brands Placeholder
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdminOrEditor();

$brands = $db->query("SELECT * FROM brands ORDER BY brand_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Brands - Admin - Technova';
include __DIR__ . '/../../includes/header.php';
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

<?php include __DIR__ . '/../../includes/footer.php'; ?>
