<?php
/**
 * Admin Products Management
 */

$projectRoot = realpath(__DIR__ . '/..');
$configPath = $projectRoot ? $projectRoot . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'config.php' : __DIR__ . '/../../includes/config.php';
if (!file_exists($configPath)) {
    $alt = realpath(__DIR__ . '/../../includes/config.php');
    if ($alt && file_exists($alt)) {
        $configPath = $alt;
    } else {
        http_response_code(500);
        echo "<h3>Configuration file not found.</h3>";
        exit;
    }
}

require_once $configPath;
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'database.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'functions.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'auth.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'admin_auth.php';

requireAdminOrEditor();

$current_user = getCurrentUser();
$action = $_GET['action'] ?? '';
$product_id = (int)($_GET['id'] ?? 0);

// Delete product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (!verifyCSRFFromRequest()) {
        setFlashMessage('Security token expired', 'error');
    } else {
        $delete_id = (int)($_POST['delete'] ?? 0);
        
        // Delete product images first
        $images = $db->getConnection()->query("SELECT image_url FROM product_images WHERE product_id = $delete_id")->fetch_all(MYSQLI_ASSOC);
        foreach ($images as $image) {
            deleteImageFile($image['image_url'], PRODUCT_UPLOAD_DIR);
        }
        $db->getConnection()->query("DELETE FROM product_images WHERE product_id = $delete_id");

        $stmt = $db->getConnection()->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            setFlashMessage('Product deleted successfully', 'success');
            redirect(SITE_URL . '/admin/products.php');
        } else {
            setFlashMessage('Error deleting product', 'error');
        }
    }
}

// Add/Edit product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete'])) {
    if (!verifyCSRFFromRequest()) {
        setFlashMessage('Security token expired', 'error');
    } else {
        $product_name = sanitizeInput($_POST['product_name'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $brand_id = (int)($_POST['brand_id'] ?? 0);
        $description = sanitizeInput($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $discount_percentage = (float)($_POST['discount_percentage'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $sku = sanitizeInput($_POST['sku'] ?? '');
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;

        if (!$product_name || $category_id <= 0 || $brand_id <= 0 || $price <= 0) {
            setFlashMessage('Please fill in all required fields', 'error');
        } else {
            $slug = generateSlug($product_name);
            $final_price = calculateDiscountPrice($price, $discount_percentage);

            if ($product_id > 0) {
                // Update existing product
                $stmt = $db->getConnection()->prepare("UPDATE products SET category_id=?, brand_id=?, product_name=?, slug=?, description=?, price=?, discount_percentage=?, final_price=?, stock=?, sku=?, is_featured=? WHERE id=?");
                $stmt->bind_param("iisssdddiiii", $category_id, $brand_id, $product_name, $slug, $description, $price, $discount_percentage, $final_price, $stock, $sku, $is_featured, $product_id);

                if ($stmt->execute()) {
                    // Replace old images if new ones uploaded
                    if (isset($_FILES['images']) && $_FILES['images']['error'][0] === UPLOAD_ERR_OK) {
                        $old_images = $db->getConnection()->query("SELECT image_url FROM product_images WHERE product_id = $product_id")->fetch_all(MYSQLI_ASSOC);
                        foreach ($old_images as $img) {
                            deleteImageFile($img['image_url'], PRODUCT_UPLOAD_DIR);
                        }
                        $db->getConnection()->query("DELETE FROM product_images WHERE product_id = $product_id");

                        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_file) {
                            $file_array = [
                                'name' => $_FILES['images']['name'][$key],
                                'tmp_name' => $tmp_file,
                                'size' => $_FILES['images']['size'][$key]
                            ];
                            $upload_result = uploadImage($file_array, PRODUCT_UPLOAD_DIR);
                            if ($upload_result['status']) {
                                $stmt_img = $db->getConnection()->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                                $stmt_img->bind_param("is", $product_id, $upload_result['filename']);
                                $stmt_img->execute();
                            }
                        }
                    }
                    setFlashMessage('Product updated successfully', 'success');
                } else {
                    setFlashMessage('Error updating product', 'error');
                }
            } else {
                // Insert new product
                $stmt = $db->getConnection()->prepare("INSERT INTO products (category_id, brand_id, product_name, slug, description, price, discount_percentage, final_price, stock, sku, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iisssdddiii", $category_id, $brand_id, $product_name, $slug, $description, $price, $discount_percentage, $final_price, $stock, $sku, $is_featured);

                if ($stmt->execute()) {
                    $new_product_id = $db->getConnection()->insert_id;

                    if (isset($_FILES['images']) && $_FILES['images']['error'][0] === UPLOAD_ERR_OK) {
                        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_file) {
                            $file_array = [
                                'name' => $_FILES['images']['name'][$key],
                                'tmp_name' => $tmp_file,
                                'size' => $_FILES['images']['size'][$key]
                            ];
                            $upload_result = uploadImage($file_array, PRODUCT_UPLOAD_DIR);
                            if ($upload_result['status']) {
                                $stmt_img = $db->getConnection()->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                                $stmt_img->bind_param("is", $new_product_id, $upload_result['filename']);
                                $stmt_img->execute();
                            }
                        }
                    }
                    setFlashMessage('Product added successfully', 'success');
                } else {
                    setFlashMessage('Error adding product', 'error');
                }
            }
            redirect(SITE_URL . '/admin/products.php');
        }
    }
}

// Get product for editing
$edit_product = null;
if ($product_id > 0) {
    $stmt = $db->getConnection()->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $edit_product = $stmt->get_result()->fetch_assoc();
}

// Get all products
$products = $db->getConnection()->query("SELECT p.*, c.category_name, b.brand_name FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN brands b ON p.brand_id = b.id ORDER BY p.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get categories and brands
$categories = $db->getConnection()->query("SELECT id, category_name FROM categories WHERE is_active = 1")->fetch_all(MYSQLI_ASSOC);
$brands = $db->getConnection()->query("SELECT id, brand_name FROM brands WHERE is_active = 1")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Products - Admin - Technova';
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header d-flex justify-content-between align-items-center mb-3">
        <h2>Products Management</h2>
        <a href="<?php echo SITE_URL; ?>/admin/products.php?action=add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>

    <?php displayFlashMessage(); ?>

    <?php if ($action === 'add' || $product_id > 0): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5><?php echo $product_id > 0 ? 'Edit Product' : 'Add New Product'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php echo getCSRFField(); ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="product_name" value="<?php echo htmlspecialchars($edit_product['product_name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU *</label>
                        <input type="text" class="form-control" name="sku" value="<?php echo htmlspecialchars($edit_product['sku'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($edit_product) && $edit_product['category_id']==$cat['id'])?'selected':''; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Brand *</label>
                        <select class="form-select" name="brand_id" required>
                            <option value="">Select Brand</option>
                            <?php foreach ($brands as $br): ?>
                            <option value="<?php echo $br['id']; ?>" <?php echo (isset($edit_product) && $edit_product['brand_id']==$br['id'])?'selected':''; ?>>
                                <?php echo htmlspecialchars($br['brand_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Price ($) *</label>
                        <input type="number" class="form-control" name="price" step="0.01" value="<?php echo htmlspecialchars($edit_product['price'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Discount (%)</label>
                        <input type="number" class="form-control" name="discount_percentage" step="0.1" value="<?php echo htmlspecialchars($edit_product['discount_percentage'] ?? '0'); ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Stock *</label>
                        <input type="number" class="form-control" name="stock" value="<?php echo htmlspecialchars($edit_product['stock'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-center">
                        <div class="form-check mt-2">
                            <input type="checkbox" class="form-check-input" id="featured" name="is_featured" <?php echo (isset($edit_product) && $edit_product['is_featured'])?'checked':''; ?>>
                            <label class="form-check-label" for="featured">Featured Product</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Images</label>
                    <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                    <small class="text-muted">Uploading new images will replace old images.</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Product</button>
                    <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="data-table">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['brand_name']); ?></td>
                    <td><?php echo formatCurrency($product['price']); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td><?php echo $product['is_featured'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td>
                    <td>
                        <a href="<?php echo SITE_URL; ?>/admin/products.php?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;">
                            <?php echo getCSRFField(); ?>
                            <input type="hidden" name="delete" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
