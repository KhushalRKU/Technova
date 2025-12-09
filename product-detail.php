<?php
/**
 * Product Detail Page
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$product_id = (int)($_GET['id'] ?? 0);

if ($product_id <= 0) {
    redirect(SITE_URL . '/products.php');
}

// Get product
$stmt = $db->prepare("SELECT p.*, c.category_name, b.brand_name FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN brands b ON p.brand_id = b.id WHERE p.id = ? AND p.is_active = 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect(SITE_URL . '/products.php');
}

// Get product images
$images = $db->query("SELECT image_url FROM product_images WHERE product_id = $product_id ORDER BY display_order")->fetch_all(MYSQLI_ASSOC);

// Get reviews
$reviews = $db->query("SELECT r.*, u.first_name, u.last_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.product_id = $product_id AND r.is_active = 1 ORDER BY r.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Check if in wishlist
$in_wishlist = false;
if (isLoggedIn() && isCustomer()) {
    $current_user = getCurrentUser();
    $in_wishlist = isProductInWishlist($product_id, $current_user['id']);
}

$page_title = $product['product_name'] . ' - Technova';
$meta_description = truncateText($product['description'], 155);
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Product Gallery -->
        <div class="col-lg-5">
            <div class="product-gallery">
                <div class="gallery-main">
                    <img id="mainImage" src="<?php echo PRODUCT_UPLOAD_URL . htmlspecialchars($images[0]['image_url'] ?? ''); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="gallery-thumbs">
                    <?php foreach ($images as $index => $image): ?>
                    <div class="gallery-thumb <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changeMainImage(this.querySelector('img').src)">
                        <img src="<?php echo PRODUCT_UPLOAD_URL . htmlspecialchars($image['image_url']); ?>" alt="Product image">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Information -->
        <div class="col-lg-7">
            <div class="product-info-section">
                <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                <h1 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>

                <div class="product-meta">
                    <div class="product-meta-item">
                        <strong>Brand:</strong> <?php echo htmlspecialchars($product['brand_name']); ?>
                    </div>
                    <div class="product-meta-item">
                        <strong>SKU:</strong> <?php echo htmlspecialchars($product['sku']); ?>
                    </div>
                    <div class="product-meta-item">
                        <strong>Stock:</strong> 
                        <?php if ($product['stock'] > 0): ?>
                            <span class="badge bg-success">In Stock (<?php echo $product['stock']; ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-rating">
                    <?php echo getStarRating($product['rating'], $product['total_reviews']); ?>
                </div>

                <!-- Pricing -->
                <div class="product-price-section">
                    <?php 
                    $discount_price = calculateDiscountPrice($product['price'], $product['discount_percentage']);
                    echo formatCurrency($discount_price);
                    ?>
                    <?php if ($product['discount_percentage'] > 0): ?>
                        <span class="product-original-price"><?php echo formatCurrency($product['price']); ?></span>
                        <span class="badge bg-danger ms-2"><?php echo round($product['discount_percentage']); ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>

                <!-- Add to Cart Section -->
                <div class="add-to-cart-section">
                    <?php if ($product['stock'] > 0): ?>
                        <div class="quantity-selector">
                            <button type="button" data-action="decrease">-</button>
                            <input type="number" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button type="button" data-action="increase">+</button>
                        </div>
                        <button class="btn btn-primary btn-lg" onclick="addToCart(<?php echo $product['id']; ?>, parseInt(document.querySelector('.quantity-selector input').value))">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg" disabled>
                            Out of Stock
                        </button>
                    <?php endif; ?>
                    <button class="btn btn-outline-danger btn-lg" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                        <i class="<?php echo $in_wishlist ? 'fas' : 'far'; ?> fa-heart"></i>
                    </button>
                </div>

                <!-- Features -->
                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex gap-3">
                        <div>
                            <i class="fas fa-truck text-primary" style="font-size: 1.5rem;"></i>
                            <p class="small mt-2">Free Shipping on Orders Over ₹50</p>
                        </div>
                        <div>
                            <i class="fas fa-shield-alt text-primary" style="font-size: 1.5rem;"></i>
                            <p class="small mt-2">100% Secure Payment</p>
                        </div>
                        <div>
                            <i class="fas fa-redo text-primary" style="font-size: 1.5rem;"></i>
                            <p class="small mt-2">30-Day Returns</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Specifications -->
    <?php if (!empty($product['specifications'])): 
        $specs = json_decode($product['specifications'], true);
        if (!empty($specs)):
    ?>
    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="product-info-section">
                <h4 class="mb-4">Specifications</h4>
                <table class="specifications-table">
                    <tbody>
                        <?php foreach ($specs as $spec_key => $spec_value): ?>
                        <tr>
                            <th><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $spec_key))); ?></th>
                            <td><?php echo htmlspecialchars($spec_value); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; endif; ?>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="reviews-section">
                <h4 class="mb-4">Customer Reviews (<?php echo count($reviews); ?>)</h4>

                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name"><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></div>
                                <div class="review-date"><?php echo formatDate($review['created_at']); ?></div>
                            </div>
                        </div>
                        <div class="review-rating">
                            <?php for ($i = 0; $i < $review['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                            <?php for ($i = $review['rating']; $i < 5; $i++) echo '<i class="far fa-star"></i>'; ?>
                        </div>
                        <div class="review-title"><?php echo htmlspecialchars($review['title']); ?></div>
                        <div class="review-comment"><?php echo htmlspecialchars($review['comment']); ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No reviews yet. Be the first to review!</p>
                <?php endif; ?>
            </div>

            <?php if (isLoggedIn() && isCustomer()): ?>
            <div class="product-info-section mt-4">
                <h5 class="mb-3">Write a Review</h5>
                <form onsubmit="submitReview(<?php echo $product['id']; ?>); return false;">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="rating<?php echo $i; ?>">
                            <label for="rating<?php echo $i; ?>" style="cursor: pointer; margin-right: 10px;">
                                <?php for ($j = 0; $j < $i; $j++) echo '<i class="fas fa-star text-warning"></i>'; ?>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Review Title</label>
                        <input type="text" class="form-control" name="review_title" placeholder="Summary of your review" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Review Comment</label>
                        <textarea class="form-control" name="review_comment" rows="4" placeholder="Share your experience..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <div class="row mt-5">
        <div class="col-12">
            <h4 class="mb-4">Related Products</h4>
            <div class="row g-4">
                <?php
                $related = $db->query("SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id AND is_active = 1 LIMIT 4")->fetch_all(MYSQLI_ASSOC);
                foreach ($related as $rel_product):
                    $rel_discount_price = calculateDiscountPrice($rel_product['price'], $rel_product['discount_percentage']);
                    $rel_images = $db->query("SELECT image_url FROM product_images WHERE product_id = {$rel_product['id']} LIMIT 1")->fetch_assoc();
                    $rel_image_url = $rel_images ? PRODUCT_UPLOAD_URL . htmlspecialchars($rel_images['image_url']) : SITE_URL . '/assets/images/no-image.jpg';
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo $rel_image_url; ?>" alt="<?php echo htmlspecialchars($rel_product['product_name']); ?>">
                        </div>
                        <div class="product-body">
                            <h5 class="product-name"><?php echo truncateText(htmlspecialchars($rel_product['product_name']), 40); ?></h5>
                            <div class="product-price">
                                <?php echo formatCurrency($rel_discount_price); ?>
                            </div>
                            <div class="product-buttons">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $rel_product['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
