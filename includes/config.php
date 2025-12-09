<?php
/**
 * TECHNOVA - Electronics E-Commerce Website
 * Configuration File
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'technova_db');

// Site Configuration
define('SITE_NAME', 'Technova');
define('SITE_URL', 'http://localhost/php/Technova1');
define('SITE_DESC', 'Premium Electronics E-Commerce Store');

// Upload Paths
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/php/Technova1/uploads/');
define('PRODUCT_UPLOAD_DIR', UPLOAD_DIR . 'products/');
define('BANNER_UPLOAD_DIR', UPLOAD_DIR . 'banners/');
define('PRODUCT_UPLOAD_URL', SITE_URL . '/uploads/products/');
define('BANNER_UPLOAD_URL', SITE_URL . '/uploads/banners/');

// Upload Limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', array('jpg', 'jpeg', 'png', 'gif', 'webp'));

// Session Settings
ini_set('session.name', 'TECHNOVA_SESS');
ini_set('session.gc_maxlifetime', 3600 * 24); // 24 hours
session_start();

// Error Reporting (Set to 0 in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Pagination
define('ITEMS_PER_PAGE', 12);

// Brand Colors
define('PRIMARY_COLOR', '#0066CC');
define('SECONDARY_COLOR', '#333333');
define('ACCENT_COLOR', '#FF6B35');
define('SUCCESS_COLOR', '#28A745');
define('DANGER_COLOR', '#DC3545');

// Demo Credentials (Change in production)
define('DEMO_ADMIN_EMAIL', 'admin@technova.com');
define('DEMO_ADMIN_PASS', 'admin123');
define('DEMO_EDITOR_EMAIL', 'editor@technova.com');
define('DEMO_EDITOR_PASS', 'editor123');
define('DEMO_USER_EMAIL', 'customer@technova.com');
define('DEMO_USER_PASS', 'customer123');

// Security
define('CSRF_TOKEN_NAME', 'technova_csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Pagination defaults
define('DEFAULT_PAGE', 1);

// Product constants
define('MIN_PRODUCT_PRICE', 0);
define('MAX_PRODUCT_PRICE', 100000);

// Order Status Options
$ORDER_STATUS = array(
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled'
);

// Payment Methods
$PAYMENT_METHODS = array(
    'cod' => 'Cash on Delivery',
    'card' => 'Credit/Debit Card',
    'upi' => 'UPI Payment',
    'wallet' => 'Wallet'
);

// User Roles
$USER_ROLES = array(
    1 => 'Admin',
    2 => 'Editor',
    3 => 'User'
);

// Set error log
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Create logs directory if not exists
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}
?>
