<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Set page variables
$page_title = 'Products - Technova Electronics Store';
$meta_description = 'Browse our complete collection of electronics, smartphones, laptops, tablets, headphones, cameras and more.';

// Get filter parameters
$category = sanitizeInput($_GET['category'] ?? '');
$brand = sanitizeInput($_GET['brand'] ?? '');
$min_price = (float)($_GET['min_price'] ?? 0);
$max_price = (float)($_GET['max_price'] ?? 100000);
$search = sanitizeInput($_GET['search'] ?? '');
$sort = sanitizeInput($_GET['sort'] ?? 'newest');
$page = (int)($_GET['page'] ?? 1);

// Build query
$where_conditions = array("p.is_active = 1");
$params = array();
$param_types = '';

if (!empty($category)) {
    $where_conditions[] = "c.slug = ?";
    $params[] = $category;
    $param_types .= 's';
}

if (!empty($brand)) {
    $where_conditions[] = "b.slug = ?";
    $params[] = $brand;
    $param_types .= 's';
}

$where_conditions[] = "p.final_price >= ? AND p.final_price <= ?";
$params[] = $min_price;
$params[] = $maxPrice = $max_price;
$param_types .= 'dd';

if (!empty($search)) {
    $where_conditions[] = "(p.product_name LIKE ? OR p.description LIKE ?)";
    $search_term = '%' . $search . '%';
    $params[] = $search_term;
    $params[] = $search_term;
    $param_types .= 'ss';
}

$where_clause = implode(' AND ', $where_conditions);

// Sorting
$order_by = '';
switch ($sort) {
    case 'price_low':
        $order_by = 'p.final_price ASC';
        break;
    case 'price_high':
        $order_by = 'p.final_price DESC';
        break;
    case 'popular':
        $order_by = 'p.total_reviews DESC';
        break;
    case 'rating':
        $order_by = 'p.rating DESC';
        break;
    default:
        $order_by = 'p.created_at DESC';
}

// Get total products count
$count_query = "SELECT COUNT(*) as total FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN brands b ON p.brand_id = b.id 
                WHERE $where_clause";

$count_stmt = $db->prepare($count_query);
if (!empty($params)) {
    $count_stmt->bind_param($param_types, ...$params);
}
$count_stmt->execute();
$count_result = $count_stmt->get_result()->fetch_assoc();
$total_products = $count_result['total'];
$total_pages = ceil($total_products / ITEMS_PER_PAGE);

// Ensure page is within range
$page = max(1, min($page, $total_pages));
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Get products
$query = "SELECT p.*, c.category_name, b.brand_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          LEFT JOIN brands b ON p.brand_id = b.id 
          WHERE $where_clause 
          ORDER BY $order_by 
          LIMIT ? OFFSET ?";

$params[] = ITEMS_PER_PAGE;
$params[] = $offset;
$param_types .= 'ii';

$stmt = $db->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get categories for filter
$categories = $db->query("SELECT id, slug, category_name FROM categories WHERE is_active = 1 ORDER BY display_order")->fetch_all(MYSQLI_ASSOC);

// Get brands for filter
$brands = $db->query("SELECT id, slug, brand_name FROM brands WHERE is_active = 1 ORDER BY brand_name")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <!-- Search Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Search</h6>
                <form method="GET">
                    <input type="text" class="form-control form-control-sm" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products...">
                    <button type="submit" class="btn btn-sm btn-primary w-100 mt-2">Search</button>
                </form>
            </div>

            <!-- Category Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Categories</h6>
                <?php foreach ($categories as $cat): ?>
                <div class="filter-option">
                    <input type="radio" name="category" id="cat_<?php echo $cat['id']; ?>" 
                           value="<?php echo htmlspecialchars($cat['slug']); ?>"
                           <?php echo $category === $cat['slug'] ? 'checked' : ''; ?>
                           onchange="filterProducts('category', this.value)">
                    <label for="cat_<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></label>
                </div>
                <?php endforeach; ?>
                <?php if (!empty($category)): ?>
                <button class="btn btn-sm btn-outline-secondary w-100 mt-2" onclick="filterProducts('category', '')">Clear</button>
                <?php endif; ?>
            </div>

            <!-- Brand Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Brands</h6>
                <?php foreach ($brands as $br): ?>
                <div class="filter-option">
                    <input type="checkbox" name="brand" id="brand_<?php echo $br['id']; ?>" 
                           value="<?php echo htmlspecialchars($br['slug']); ?>"
                           <?php echo $brand === $br['slug'] ? 'checked' : ''; ?>
                           onchange="filterProducts('brand', this.value)">
                    <label for="brand_<?php echo $br['id']; ?>"><?php echo htmlspecialchars($br['brand_name']); ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Price Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Price Range</h6>
                <div class="price-range">
                    <label class="small">Min Price: $<span id="minPriceDisplay"><?php echo number_format($min_price); ?></span></label>
                    <input type="range" class="form-range" name="min_price" data-filter="min_price" 
                           min="0" max="100000" step="50" value="<?php echo $min_price; ?>">
                </div>
                <div class="price-range mt-2">
                    <label class="small">Max Price: $<span id="maxPriceDisplay"><?php echo number_format($maxPrice); ?></span></label>
                    <input type="range" class="form-range" name="max_price" data-filter="max_price" 
                           min="0" max="100000" step="50" value="<?php echo $maxPrice; ?>">
                </div>
                <div class="price-display mt-3">
                    <span>$<?php echo number_format($min_price); ?> - $<?php echo number_format($maxPrice); ?></span>
                </div>
            </div>

            <!-- Ratings Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Ratings</h6>
                <?php for ($i = 5; $i >= 3; $i--): ?>
                <div class="filter-option">
                    <input type="checkbox" id="rating_<?php echo $i; ?>" value="<?php echo $i; ?>">
                    <label for="rating_<?php echo $i; ?>">
                        <span class="text-warning">
                            <?php for ($j = 0; $j < $i; $j++) echo '<i class="fas fa-star"></i>'; ?>
                            <?php for ($j = $i; $j < 5; $j++) echo '<i class="far fa-star"></i>'; ?>
                        </span>
                        <span class="text-muted">&amp; Up</span>
                    </label>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Products Section -->
        <div class="col-lg-9">
            <!-- Sorting Bar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">
                        <?php 
                        if (!empty($search)) {
                            echo 'Search Results: "' . htmlspecialchars($search) . '"';
                        } else if (!empty($category)) {
                            echo 'Category: ' . htmlspecialchars($category);
                        } else {
                            echo 'All Products';
                        }
                        ?>
                    </h5>
                    <small class="text-muted"><?php echo $total_products; ?> products found</small>
                </div>

                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width: auto;" onchange="sortProducts(this.value)">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                        <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                        <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>Top Rated</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (empty($products)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <h5>No products found</h5>
                    <p class="text-muted">Try adjusting your filters</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">View All Products</a>
                </div>
            <?php else: ?>
                <div class="row g-4 mb-4">
                    <?php foreach ($products as $product):
                        $discount_price = calculateDiscountPrice($product['price'], $product['discount_percentage']);
                        $product_images = $db->query("SELECT image_url FROM product_images WHERE product_id = " . $product['id'] . " ORDER BY display_order LIMIT 1;")->fetch_assoc();
                        $image_url = $product_images ? PRODUCT_UPLOAD_URL . htmlspecialchars($product_images['image_url']) : SITE_URL . '/assets/images/no-image.jpg';
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                                <?php if ($product['discount_percentage'] > 0): ?>
                                <span class="product-badge sale"><?php echo round($product['discount_percentage']); ?>% OFF</span>
                                <?php endif; ?>
                                <?php if ($product['stock'] <= 0): ?>
                                <span class="product-badge" style="background-color: #999;">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-body">
                                <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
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
                                    <button <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?> onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary btn-sm flex-grow-1">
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

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>">First</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>">Previous</a>
                        </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>">Next</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>">Last</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
