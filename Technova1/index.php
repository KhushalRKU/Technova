<?php
// Include required files
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Set page variables
$page_title = 'Home - Welcome to Technova';
$meta_description = 'Discover premium electronics and latest tech gadgets at Technova. Shop smartphones, laptops, headphones and more with best prices.';

// Include header
include __DIR__ . '/includes/header.php';

// Get featured products
$query = "SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 ORDER BY created_at DESC LIMIT 8";
$featured_products = $db->query($query)->fetch_all(MYSQLI_ASSOC);

// Get categories
$query = "SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC LIMIT 7";
$categories = $db->query($query)->fetch_all(MYSQLI_ASSOC);

// Get banners
$query = "SELECT * FROM banners WHERE is_active = 1 ORDER BY position ASC";
$banners = $db->query($query)->fetch_all(MYSQLI_ASSOC);

// Get latest products
$query = "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 12";
$latest_products = $db->query($query)->fetch_all(MYSQLI_ASSOC);
?>

    <!-- Hero Section with Banner -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Welcome to Technova</h1>
                    <p>Your Ultimate Destination for Premium Electronics & Tech Gadgets</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-cart"></i> Start Shopping
                    </a>
                </div>
                <div class="col-lg-6 text-end d-none d-lg-block">
                    <svg style="max-width: 300px; opacity: 0.9;" viewBox="0 0 200 200">
                        <rect x="20" y="30" width="160" height="140" fill="#FF6B35" rx="10" opacity="0.2"/>
                        <circle cx="100" cy="100" r="60" fill="#0066CC" opacity="0.3"/>
                        <path d="M 70 80 L 130 80 L 130 120 L 70 120 Z" fill="#FF6B35" rx="5"/>
                        <circle cx="100" cy="100" r="40" fill="none" stroke="#0066CC" stroke-width="3"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Promotions Banner Carousel -->
    <?php if (!empty($banners)): ?>
    <div class="container my-4">
        <div id="bannerCarousel" class="carousel slide banner-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($banners as $index => $banner): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="banner-item" style="background-image: url('<?php echo PRODUCT_UPLOAD_URL . htmlspecialchars($banner['banner_image']); ?>');">
                        <div class="banner-content">
                            <h2><?php echo htmlspecialchars($banner['banner_title']); ?></h2>
                            <?php if (!empty($banner['banner_text'])): ?>
                            <p><?php echo htmlspecialchars($banner['banner_text']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($banner['banner_url'])): ?>
                            <a href="<?php echo htmlspecialchars($banner['banner_url']); ?>" class="btn btn-light">Learn More</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Categories Section -->
    <div class="container my-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Shop by Category</h2>
            <p class="text-muted">Browse our popular product categories</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo htmlspecialchars($category['slug']); ?>" class="text-decoration-none">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="category-name"><?php echo htmlspecialchars($category['category_name']); ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Featured Deals Section -->
    <div class="container my-5">
        <div class="deal-card">
            <h3><i class="fas fa-fire"></i> Hot Deals This Week</h3>
            <p>Grab amazing offers on best-selling electronics. Limited stocks available!</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-light">View All Deals</a>
        </div>
    </div>

    <!-- Featured Products Section -->
    <div class="container my-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Featured Products</h2>
            <p class="text-muted">Handpicked selections for you</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured_products as $product): 
                $discount_price = calculateDiscountPrice($product['price'], $product['discount_percentage']);
                $product_images = $db->query("SELECT image_url FROM product_images WHERE product_id = " . $product['id'] . " ORDER BY display_order LIMIT 1;")->fetch_assoc();
                $image_url = $product_images ? PRODUCT_UPLOAD_URL . htmlspecialchars($product_images['image_url']) : SITE_URL . '/assets/images/no-image.jpg';
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if ($product['discount_percentage'] > 0): ?>
                        <span class="product-badge sale"><?php echo round($product['discount_percentage']); ?>% OFF</span>
                        <?php endif; ?>
                        <?php if ($product['is_featured']): ?>
                        <span class="product-badge featured">Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <div class="product-category"><?php echo getCategoryName($product['category_id']); ?></div>
                        <h3 class="product-name"><?php echo truncateText(htmlspecialchars($product['product_name']), 50); ?></h3>
                        <div class="product-rating">
                            <?php echo getStarRating($product['rating'], $product['total_reviews']); ?>
                        </div>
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
                            <button class="btn btn-outline-danger btn-sm" data-product-id="<?php echo $product['id']; ?>" data-action="wishlist" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Latest Products Section -->
    <div class="container my-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Latest Arrivals</h2>
            <p class="text-muted">Recently added to our collection</p>
        </div>
        <div class="row g-4">
            <?php foreach ($latest_products as $product): 
                $discount_price = calculateDiscountPrice($product['price'], $product['discount_percentage']);
                $product_images = $db->query("SELECT image_url FROM product_images WHERE product_id = " . $product['id'] . " ORDER BY display_order LIMIT 1;")->fetch_assoc();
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
                        <h3 class="product-name"><?php echo truncateText(htmlspecialchars($product['product_name']), 50); ?></h3>
                        <div class="product-rating">
                            <?php echo getStarRating($product['rating'], $product['total_reviews']); ?>
                        </div>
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
                            <button class="btn btn-outline-danger btn-sm" data-product-id="<?php echo $product['id']; ?>" data-action="wishlist" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-light py-5 my-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div>
                        <i class="fas fa-shipping-fast text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                        <h5>Free Shipping</h5>
                        <p class="text-muted">On orders over $50</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div>
                        <i class="fas fa-shield-alt text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                        <h5>Secure Payment</h5>
                        <p class="text-muted">100% secure transactions</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div>
                        <i class="fas fa-redo text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                        <h5>Easy Returns</h5>
                        <p class="text-muted">30-day return policy</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div>
                        <i class="fas fa-headset text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                        <h5>24/7 Support</h5>
                        <p class="text-muted">Dedicated customer service</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
// Include footer
include __DIR__ . '/includes/footer.php';
?>
