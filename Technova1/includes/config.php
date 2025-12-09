<?php
/**
 * TECHNOVA - Electronics E-Commerce Website
 * Configuration File (FIXED VERSION)
 * 
 * Session, CSRF, and database settings must be configured before any authentication.
 */

// ============================================================================
// SESSION CONFIGURATION (BEFORE SESSION START)
// ============================================================================
ini_set('session.name', 'TECHNOVA_SESS');
ini_set('session.gc_maxlifetime', 86400); // 24 hours
ini_set('session.cookie_httponly', 1);   // Prevent JavaScript access
ini_set('session.cookie_secure', 0);     // Set to 1 in production with HTTPS
ini_set('session.use_strict_mode', 1);   // Reject invalid session IDs

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================================
// DATABASE CONFIGURATION
// ============================================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'technova_db');
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// SECURITY CONFIGURATION
// ============================================================================
define('CSRF_TOKEN_NAME', 'technova_csrf_token');
define('SESSION_TIMEOUT', 28800); // 8 hours in seconds
define('LOGIN_REDIRECT_DELAY', 0); // No delay; set to 1000 in production for user-visible redirect

// ============================================================================
// SITE CONFIGURATION
// ============================================================================
define('SITE_NAME', 'Technova');
define('SITE_URL', 'http://localhost/php/Technova1');
define('SITE_DESC', 'Premium Electronics E-Commerce Store');
define('SITE_PROTOCOL', 'http'); // Change to 'https' in production

// ============================================================================
// UPLOAD CONFIGURATION
// ============================================================================
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/php/Technova1/uploads/');
define('PRODUCT_UPLOAD_DIR', UPLOAD_DIR . 'products/');
define('BANNER_UPLOAD_DIR', UPLOAD_DIR . 'banners/');
define('PRODUCT_UPLOAD_URL', SITE_URL . '/uploads/products/');
define('BANNER_UPLOAD_URL', SITE_URL . '/uploads/banners/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', array('jpg', 'jpeg', 'png', 'gif', 'webp'));

// ============================================================================
// ERROR REPORTING AND LOGGING
// ============================================================================
error_reporting(E_ALL);
ini_set('display_errors', 0);          // Never display errors to users
ini_set('log_errors', 1);              // Log errors to error_log
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Create logs directory if not exists
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

// ============================================================================
// TIMEZONE CONFIGURATION
// ============================================================================
date_default_timezone_set('Asia/Kolkata');

// ============================================================================
// PAGINATION
// ============================================================================
define('ITEMS_PER_PAGE', 12);
define('DEFAULT_PAGE', 1);

// ============================================================================
// UI CONSTANTS
// ============================================================================
define('PRIMARY_COLOR', '#0066CC');
define('SECONDARY_COLOR', '#333333');
define('ACCENT_COLOR', '#FF6B35');
define('SUCCESS_COLOR', '#28A745');
define('DANGER_COLOR', '#DC3545');

// ============================================================================
// PRODUCT LIMITS
// ============================================================================
define('MIN_PRODUCT_PRICE', 0);
define('MAX_PRODUCT_PRICE', 100000);

// ============================================================================
// ROLE MAPPING
// ============================================================================
$USER_ROLES = array(
    1 => 'Admin',
    2 => 'Editor',
    3 => 'User'
);

// ============================================================================
// ORDER STATUS OPTIONS
// ============================================================================
$ORDER_STATUS = array(
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled'
);

// ============================================================================
// PAYMENT METHODS
// ============================================================================
$PAYMENT_METHODS = array(
    'cod' => 'Cash on Delivery',
    'card' => 'Credit/Debit Card',
    'upi' => 'UPI Payment',
    'wallet' => 'Wallet'
);

// ============================================================================
// DEMO CREDENTIALS (CHANGE IN PRODUCTION)
// ============================================================================
define('DEMO_ADMIN_EMAIL', 'admin@example.com');
define('DEMO_ADMIN_PASS', 'admin123');
define('DEMO_EDITOR_EMAIL', 'editor@example.com');
define('DEMO_EDITOR_PASS', 'editor123');
define('DEMO_USER_EMAIL', 'customer@example.com');
define('DEMO_USER_PASS', 'customer123');

?>
