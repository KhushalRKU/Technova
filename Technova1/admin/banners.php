<?php
// Admin Banners Placeholder
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

$banners = $db->query("SELECT * FROM banners ORDER BY position ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Banners - Admin - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2 class="mb-0">Banners Management</h2>
        <a href="<?php echo SITE_URL; ?>/admin/banners.php?action=add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Banner
        </a>
    </div>

    <div class="data-table mt-4">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $banner): ?>
                <tr>
                    <td><?php echo htmlspecialchars($banner['banner_title']); ?></td>
                    <td><?php echo $banner['position']; ?></td>
                    <td><span class="badge bg-<?php echo $banner['is_active'] ? 'success' : 'secondary'; ?>">
                        <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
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
