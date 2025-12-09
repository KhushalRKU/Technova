<?php
/**
 * User Wishlist Page
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();
$current_user = getCurrentUser();

// Get wishlist items
$wishlist_items = $db->query("SELECT p.*, w.id as wishlist_id FROM wishlist w LEFT JOIN products p ON w.product_id = p.id WHERE w.user_id = {$current_user['id']} AND p.is_active = 1 ORDER BY w.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'My Wishlist - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container my-5">
    <h3 class="mb-4">My Wishlist (<?php echo count($wishlist_items); ?> items)</h3>

    <?php if (empty($wishlist_items)): ?>
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-heart" style="font-size: 3rem; margin-bottom: 15px;"></i>
            <h5>Your wishlist is empty</h5>
            <p class="text-muted">Add items from the product pages</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($wishlist_items as $product):
                $discount_price = calculateDiscountPrice($product['price'], $product['discount_percentage']);
                $product_images = $db->query("SELECT image_url FROM product_images WHERE product_id = {$product['id']} LIMIT 1")->fetch_assoc();
                $image_url = $product_images ? PRODUCT_UPLOAD_URL . htmlspecialchars($product_images['image_url']) : SITE_URL . '/assets/images/no-image.jpg';
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if ($product['discount_percentage'] > 0): ?>
                        <span class="product-badge sale"><?php echo round($product['discount_percentage']); ?>% OFF</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <div class="product-category"><?php echo getCategoryName($product['category_id']); ?></div>
                        <h5 class="product-name"><?php echo truncateText(htmlspecialchars($product['product_name']), 50); ?></h5>
                        <div class="product-price">
                            <?php echo formatCurrency($discount_price); ?>
                            <?php if ($product['discount_percentage'] > 0): ?>
                            <span class="product-original-price"><?php echo formatCurrency($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-buttons">
                            <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="removeFromWishlist(<?php echo $product['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
