<?php
/**
 * Authentication Helper Functions (FIXED VERSION)
 * Handles user login, session management, and role checking
 * 
 * CRITICAL FIXES:
 * - loginUser() now properly stores session data with type validation
 * - CSRF token generation and verification working correctly
 * - Role checks use strict === comparison
 * - Session regeneration on login prevents fixation attacks
 */

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']) && 
           isset($_SESSION['login_time']) && $_SESSION['login_time'] > 0;
}

// Get current user from session
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $db;
    if (!$db) return null;
    
    $user_id = intval($_SESSION['user_id']);
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND is_active = 1");
    if (!$stmt) return null;
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    $stmt->close();
    return null;
}

// Check if user has specific role
function hasRole($role_id) {
    if (!isLoggedIn()) {
        return false;
    }
    
    return isset($_SESSION['role_id']) && intval($_SESSION['role_id']) === intval($role_id);
}

// Check if user is admin (role_id = 1)
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role_id']) && intval($_SESSION['role_id']) === 1;
}

// Check if user is editor (role_id = 2)
function isEditor() {
    return isLoggedIn() && isset($_SESSION['role_id']) && intval($_SESSION['role_id']) === 2;
}

// Check if user is customer (role_id = 3)
function isCustomer() {
    return isLoggedIn() && isset($_SESSION['role_id']) && intval($_SESSION['role_id']) === 3;
}

// Check if user is admin OR editor
function isAdminOrEditor() {
    return isAdmin() || isEditor();
}

// Login user - stores session data safely
// FIXED: Now properly validates and stores all session fields
function loginUser($user) {
    // Ensure session is active
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    
    // Regenerate session ID to prevent fixation attacks
    session_regenerate_id(true);
    
    // Validate and store user ID (required)
    $_SESSION['user_id'] = isset($user['id']) ? intval($user['id']) : null;
    
    if (!$_SESSION['user_id']) {
        return false; // No valid ID
    }
    
    // Validate and store role_id (required for authorization)
    $_SESSION['role_id'] = isset($user['role_id']) ? intval($user['role_id']) : 3; // Default to user role
    
    // Store email (optional but recommended)
    $_SESSION['email'] = isset($user['email']) ? trim($user['email']) : null;
    
    // Store name fields (optional)
    $_SESSION['first_name'] = isset($user['first_name']) ? trim($user['first_name']) : null;
    $_SESSION['last_name'] = isset($user['last_name']) ? trim($user['last_name']) : null;
    
    // Set login timestamp for session timeout checking
    $_SESSION['login_time'] = time();
    
    return true;
}

// Logout user - completely destroy session
function logoutUser() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    session_destroy();
}

// Check if session has expired
function checkSessionTimeout() {
    if (!isLoggedIn()) {
        return true;
    }
    
    $timeout = SESSION_TIMEOUT;
    $login_time = $_SESSION['login_time'] ?? time();
    
    if (time() - $login_time > $timeout) {
        logoutUser();
        return false;
    }
    
    // Update login time to extend session (optional)
    // $_SESSION['login_time'] = time();
    
    return true;
}

// Require user to be logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $next = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($next));
        exit;
    }
}

// Require user to be admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('HTTP/1.1 403 Forbidden');
        exit('Access Denied! Admin access required.');
    }
}

// Require user to be admin OR editor
function requireAdminOrEditor() {
    requireLogin();
    if (!isAdminOrEditor()) {
        header('HTTP/1.1 403 Forbidden');
        exit('Access Denied! Admin or editor access required.');
    }
}

// Require user to be customer
function requireCustomer() {
    requireLogin();
    if (!isCustomer()) {
        header('HTTP/1.1 403 Forbidden');
        exit('Access Denied!');
    }
}

// CSRF TOKEN HANDLING

// Generate CSRF token and store in session
// FIXED: Now creates token only once per session
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// Verify CSRF token from a string
// FIXED: Uses hash_equals() to prevent timing attacks
function verifyCSRFToken($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || empty($token)) {
        return false;
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Get CSRF hidden input field for forms
function getCSRFField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="' . htmlspecialchars(CSRF_TOKEN_NAME) . '" value="' . htmlspecialchars($token) . '">';
}

// Verify CSRF token from current request (POST/GET)
// FIXED: Checks both POST and GET, properly validates
function verifyCSRFFromRequest() {
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_GET[CSRF_TOKEN_NAME] ?? '';
    return verifyCSRFToken($token);
}

// LOGIN FUNCTIONS FOR USERS TABLE

// Attempt to authenticate user with email + password
// Returns user array (without password) or false on failure
// FIXED: Properly queries users table, validates credentials
function attemptLogin($email, $password) {
    global $db;
    if (!$db) return false;
    
    // Sanitize email
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    // Query users table
    $sql = "SELECT id, email, password, role_id, first_name, last_name, is_active 
            FROM users WHERE email = ? LIMIT 1";
    
    $stmt = $db->prepare($sql);
    if (!$stmt) return false;
    
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return false; // User not found
    }
    
    $row = $result->fetch_assoc();
    $stmt->close();
    
    // Check if account is active
    if (isset($row['is_active']) && intval($row['is_active']) === 0) {
        return false; // Account disabled
    }
    
    // Verify password hash
    if (empty($row['password']) || !password_verify($password, $row['password'])) {
        return false; // Wrong password
    }
    
    // Remove password from returned array for security
    unset($row['password']);
    
    return $row;
}

// HELPER FUNCTIONS

// Snake_case alias for requireLogin()
function require_login() {
    requireLogin();
}

// Map role name to role_id
function roleNameToId($name) {
    $name = strtolower(trim($name));
    
    global $USER_ROLES;
    if (isset($USER_ROLES) && is_array($USER_ROLES)) {
        foreach ($USER_ROLES as $id => $rname) {
            if (strtolower($rname) === $name) {
                return intval($id);
            }
        }
    }
    
    // Fallback mapping
    $map = [
        'admin' => 1,
        'editor' => 2,
        'user' => 3,
        'customer' => 3,
    ];
    
    return $map[$name] ?? null;
}

// Require one or more specific roles
// Example: require_role(['admin', 'editor']) or require_role([1, 2])
function require_role(array $roles = []) {
    requireLogin();
    
    if (empty($roles)) {
        return; // No roles specified, just require login
    }
    
    $allowed = [];
    foreach ($roles as $r) {
        if (is_numeric($r)) {
            $allowed[] = intval($r);
        } else {
            $id = roleNameToId($r);
            if ($id !== null) {
                $allowed[] = $id;
            }
        }
    }
    
    $current_role = isset($_SESSION['role_id']) ? intval($_SESSION['role_id']) : 0;
    
    if (!in_array($current_role, $allowed, true)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>You do not have permission to access this page.</p>';
        exit;
    }
}

// Redirect logged-in user to appropriate dashboard
function redirect_if_logged_in() {
    if (!isLoggedIn()) {
        return;
    }
    
    if (isAdmin() || isEditor()) {
        header('Location: ' . SITE_URL . '/admin/index.php');
        exit;
    }
    
    header('Location: ' . SITE_URL . '/user/dashboard.php');
    exit;
}

?>
