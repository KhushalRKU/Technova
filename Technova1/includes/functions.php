<?php
/**
 * Helper Functions
 */

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Sanitize email
function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, array('cost' => 10));
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate slug from string
function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

// Format price
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Format currency
function formatCurrency($value) {
    return '$' . number_format($value, 2, '.', ',');
}

// Calculate discount price
function calculateDiscountPrice($original_price, $discount_percentage) {
    if ($discount_percentage <= 0) return $original_price;
    return $original_price - ($original_price * $discount_percentage / 100);
}

// Format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Format datetime
function formatDateTime($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

// Get file extension
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

// Generate unique filename
function generateUniqueFilename($original_filename) {
    $extension = getFileExtension($original_filename);
    return time() . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
}

// Validate image file
function validateImageFile($file) {
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return array('status' => false, 'message' => 'File size exceeds maximum limit');
    }

    $extension = getFileExtension($file['name']);
    if (!in_array($extension, ALLOWED_IMAGE_TYPES)) {
        return array('status' => false, 'message' => 'Invalid file type');
    }

    return array('status' => true);
}

// Upload image
function uploadImage($file, $directory) {
    $validation = validateImageFile($file);
    if (!$validation['status']) {
        return $validation;
    }

    // Create directory if not exists
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $filename = generateUniqueFilename($file['name']);
    $filepath = $directory . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return array('status' => true, 'filename' => $filename);
    } else {
        return array('status' => false, 'message' => 'Failed to upload file');
    }
}

// Delete image file
function deleteImageFile($filename, $directory) {
    $filepath = $directory . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return true;
}

// Redirect
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Set flash message
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = array(
        'message' => $message,
        'type' => $type
    );
}

// Get flash message
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// Display flash message
function displayFlashMessage() {
    $message = getFlashMessage();
    if ($message) {
        $type = $message['type'];
        $text = htmlspecialchars($message['message']);
        echo '<div class="alert alert-' . ($type === 'error' ? 'danger' : $type) . ' alert-dismissible fade show" role="alert">
                ' . $text . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}

// Generate order number
function generateOrderNumber() {
    return 'ORD-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
}

// Get average rating
function getAverageRating($product_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = ? AND is_active = 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return round($result['avg_rating'] ?? 0, 1);
}

// Get review count
function getReviewCount($product_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM reviews WHERE product_id = ? AND is_active = 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'] ?? 0;
}

// Generate star rating HTML
function getStarRating($rating, $reviews_count = 0) {
    $full_stars = floor($rating);
    $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = 5 - $full_stars - $half_star;
    
    $html = '';
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '<i class="fas fa-star"></i>';
    }
    if ($half_star) {
        $html .= '<i class="fas fa-star-half-alt"></i>';
    }
    for ($i = 0; $i < $empty_stars; $i++) {
        $html .= '<i class="far fa-star"></i>';
    }
    
    $html .= ' <span class="ms-1">(' . $reviews_count . ')</span>';
    return $html;
}

// Truncate text
function truncateText($text, $limit = 100, $append = '...') {
    if (strlen($text) > $limit) {
        return substr($text, 0, $limit - strlen($append)) . $append;
    }
    return $text;
}

// Get category name by ID
function getCategoryName($category_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT category_name FROM categories WHERE id = ? AND is_active = 1 LIMIT 1");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['category_name'];
    }
    return 'Unknown';
}

// Get brand name by ID
function getBrandName($brand_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT brand_name FROM brands WHERE id = ? AND is_active = 1 LIMIT 1");
    $stmt->bind_param("i", $brand_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['brand_name'];
    }
    return 'Unknown';
}

// Get user cart
function getUserCart($user_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT id FROM carts WHERE user_id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }
    
    // Create new cart
    $stmt = $db->prepare("INSERT INTO carts (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    return $db->lastInsertId();
}

// Get cart total
function getCartTotal($cart_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT SUM(quantity * price) as total FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['total'] ?? 0;
}

// Get cart items count
function getCartItemsCount($cart_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'] ?? 0;
}

// Check if product in wishlist
function isProductInWishlist($product_id, $user_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT id FROM wishlist WHERE product_id = ? AND user_id = ? LIMIT 1");
    $stmt->bind_param("ii", $product_id, $user_id);
    $stmt->execute();
    
    return $stmt->get_result()->num_rows > 0;
}

// Get wishlist count
function getWishlistCount($user_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'] ?? 0;
}

// Escape JSON
function escapeJSON($data) {
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// Get percentage off
function getPercentageOff($original_price, $discount_percentage) {
    if ($discount_percentage > 0) {
        return round($discount_percentage) . '% OFF';
    }
    return '';
}
?>
