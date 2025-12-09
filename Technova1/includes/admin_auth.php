<?php
/**
 * Admin Authentication Helpers (FIXED VERSION)
 * 
 * Handles admin login from `admins` table with columns:
 * - id (INT UNSIGNED, PRIMARY KEY)
 * - name (VARCHAR)
 * - email (VARCHAR, UNIQUE)
 * - password (VARCHAR, bcrypt hash)
 * - role_id (TINYINT: 1=Admin, 2=Editor)
 * - created_at (DATETIME)
 * 
 * CRITICAL FIXES:
 * - adminAttemptLogin() queries only the admins table (not users)
 * - Supports both email and name lookup
 * - Validates role_id 1 or 2 (admin/editor only)
 * - Returns normalized admin array for loginAdmin()
 * - loginAdmin() properly sets session with _admin_ prefix
 * - getCurrentAdmin() retrieves current admin from session
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// ============================================================================
// MAIN ADMIN LOGIN FUNCTION
// ============================================================================

/**
 * Attempt to login an admin using email or name
 * 
 * @param string $identifier Email or admin name
 * @param string $password Plain password (will be verified against hash)
 * @return array|false Admin array with keys: id, email, name, role_id, created_at OR false
 */
function adminAttemptLogin(string $identifier, string $password) {
    global $db;
    
    if (!$db) {
        return false;
    }
    
    // Trim and validate identifier
    $identifier = trim($identifier);
    if (empty($identifier) || empty($password)) {
        return false;
    }
    
    // Check if identifier looks like an email
    $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
    
    // Build WHERE clause
    if ($isEmail) {
        // Search by email
        $sql = "SELECT id, name, email, password, role_id, created_at FROM admins WHERE email = ? LIMIT 1";
    } else {
        // Search by name
        $sql = "SELECT id, name, email, password, role_id, created_at FROM admins WHERE name = ? LIMIT 1";
    }
    
    // Prepare statement
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        error_log('Admin login prepare error: ' . $db->error);
        return false;
    }
    
    // Bind parameter
    $stmt->bind_param('s', $identifier);
    
    // Execute
    $stmt->execute();
    $result = $stmt->get_result();
    
    // No admin found
    if ($result->num_rows === 0) {
        $stmt->close();
        return false;
    }
    
    // Fetch admin row
    $row = $result->fetch_assoc();
    $stmt->close();
    
    // Validate password
    if (empty($row['password']) || !password_verify($password, $row['password'])) {
        // Wrong password
        return false;
    }
    
    // Validate role_id (must be 1 or 2)
    $role_id = isset($row['role_id']) ? intval($row['role_id']) : 0;
    if (!in_array($role_id, [1, 2], true)) {
        // Invalid role (not admin or editor)
        return false;
    }
    
    // Return normalized admin array (without password)
    return [
        'id' => intval($row['id']),
        'email' => $row['email'] ?? null,
        'name' => $row['name'] ?? null,
        'role_id' => $role_id,
        'created_at' => $row['created_at'] ?? null,
    ];
}

// Alias for backward compatibility
function attemptAdminLogin(string $identifier, string $password) {
    return adminAttemptLogin($identifier, $password);
}

// ============================================================================
// SESSION MANAGEMENT FOR ADMINS
// ============================================================================

/**
 * Log in an admin user by setting session variables
 * Uses loginUser() from auth.php for consistency
 * 
 * @param array $admin Admin array from adminAttemptLogin()
 * @return bool Success
 */
function loginAdmin(array $admin) {
    // Ensure session is active
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    
    // Regenerate session ID
    session_regenerate_id(true);
    
    // Check if loginUser() exists in auth.php
    if (!function_exists('loginUser')) {
        // Fallback: set session directly
        $_SESSION['user_id'] = $admin['id'] ?? null;
        $_SESSION['email'] = $admin['email'] ?? null;
        $_SESSION['role_id'] = $admin['role_id'] ?? 2; // Default to editor
        $_SESSION['first_name'] = $admin['name'] ?? null;
        $_SESSION['last_name'] = null;
        $_SESSION['login_time'] = time();
        $_SESSION['is_admin_account'] = 1; // Mark as admin session
        
        return !!$_SESSION['user_id'];
    }
    
    // Use loginUser() from auth.php
    $user = [
        'id' => $admin['id'] ?? null,
        'email' => $admin['email'] ?? null,
        'role_id' => $admin['role_id'] ?? 2,
        'first_name' => $admin['name'] ?? null,
        'last_name' => null,
    ];
    
    $success = loginUser($user);
    
    // Mark session as admin account
    if ($success) {
        $_SESSION['is_admin_account'] = 1;
    }
    
    return $success;
}

/**
 * Get current logged-in admin from session
 * 
 * @return array|null Admin data OR null if not logged in as admin
 */
function getCurrentAdmin() {
    // Check if admin is logged in
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin_account'])) {
        return null;
    }
    
    global $db;
    if (!$db) {
        return null;
    }
    
    // Get admin from database
    $admin_id = intval($_SESSION['user_id']);
    $sql = "SELECT id, name, email, role_id, created_at FROM admins WHERE id = ? LIMIT 1";
    
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        return null;
    }
    
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return null;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    return $admin;
}

/**
 * Check if current user is logged in as an admin
 * 
 * @return bool True if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['user_id']) && 
           isset($_SESSION['is_admin_account']) && 
           isset($_SESSION['role_id']) &&
           in_array(intval($_SESSION['role_id']), [1, 2], true);
}

/**
 * Require admin login
 * Redirect to login page if not logged in as admin
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
}

/**
 * Require admin role (role_id = 1)
 * Reject if editor or lower
 */
function requireAdminRole() {
    if (!isset($_SESSION['role_id']) || intval($_SESSION['role_id']) !== 1) {
        http_response_code(403);
        exit('Access Denied! Admin role required.');
    }
}

?>
