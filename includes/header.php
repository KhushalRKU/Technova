<?php
// Get page title if set
$page_title = $page_title ?? 'Welcome to ' . SITE_NAME;
$meta_description = $meta_description ?? SITE_DESC;

// Get current user if logged in (prefer admin session when present)
$current_user = getCurrentUser() ?? (function_exists('getCurrentAdmin') ? getCurrentAdmin() : null);
$cart_count = 0;
$wishlist_count = 0;

if ($current_user && isCustomer()) {
    $cart_id = getUserCart($current_user['id']);
    $cart_count = getCartItemsCount($cart_id);
    $wishlist_count = getWishlistCount($current_user['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta name="theme-color" content="#0066CC">
    
    <title><?php echo htmlspecialchars($page_title); ?> | <?php echo SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo SITE_URL; ?>/assets/images/favicon.svg">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Technova CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #0066CC 0%, #003d99 100%);">
        <div class="container-fluid">
            <!-- Logo & Brand -->
            <a class="navbar-brand d-flex align-items-center" href="<?php echo SITE_URL; ?>">
                <svg class="technova-logo" viewBox="0 0 100 40" width="35" height="14" style="margin-right: 8px;">
                    <!-- Tech Logo Design -->
                    <rect x="5" y="8" width="8" height="24" fill="#FF6B35" rx="1"/>
                    <rect x="16" y="5" width="8" height="27" fill="#0066CC" rx="1"/>
                    <rect x="27" y="12" width="8" height="20" fill="#FF6B35" rx="1"/>
                    <circle cx="40" cy="22" r="7" fill="none" stroke="#0066CC" stroke-width="2"/>
                    <path d="M 50 12 L 55 32 L 60 22 L 65 32 L 70 12" stroke="#FF6B35" stroke-width="2" fill="none" stroke-linecap="round"/>
                    <text x="76" y="28" font-size="8" font-weight="bold" fill="#0066CC">Tech</text>
                </svg>
                <strong><?php echo SITE_NAME; ?></strong>
            </a>
            
            <!-- Search Bar (Desktop) -->
            <div class="d-none d-lg-flex flex-grow-1 mx-3">
                <form class="w-100" action="<?php echo SITE_URL; ?>/products.php" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search products..." name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Right Side - Icons & Menu -->
            <div class="d-flex align-items-center gap-2">
                <?php if ($current_user && isCustomer()): ?>
                    <!-- Wishlist -->
                    <a href="<?php echo SITE_URL; ?>/user/wishlist.php" class="btn btn-sm btn-outline-light position-relative" title="Wishlist">
                        <i class="far fa-heart"></i>
                        <?php if ($wishlist_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill">
                                <?php echo $wishlist_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Cart -->
                    <a href="<?php echo SITE_URL; ?>/user/cart.php" class="btn btn-sm btn-outline-light position-relative" title="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill">
                                <?php echo $cart_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/orders.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php elseif ($current_user && isAdminOrEditor()): ?>
                    <!-- Admin/Editor Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-tie"></i> <?php echo ucfirst($USER_ROLES[$current_user['role_id']]); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/products.php">Products</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/categories.php">Categories</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/brands.php">Brands</a></li>
                            <?php if (isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/banners.php">Banners</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/users.php">Users</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/orders.php">Orders</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Login/Register -->
                    <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-sm btn-light">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                    <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-sm btn-outline-light">
                        Register
                    </a>
                <?php endif; ?>
                
                <!-- Burger Menu (Mobile) -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Search (Mobile only) -->
    <div class="d-lg-none bg-light border-bottom py-2">
        <div class="container-fluid">
            <form action="<?php echo SITE_URL; ?>/products.php" method="GET">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Search..." name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Page Content Start -->
    <main class="main-content">
