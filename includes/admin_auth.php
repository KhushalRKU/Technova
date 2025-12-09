<?php
/**
 * Admin Authentication Functions
 * Handles admin/editor login via admins table
 */

// Ensure config is loaded
if (!defined('DB_HOST')) {
    require_once __DIR__ . '/config.php';
}

// Get global database connection
function getAdminDB() {
    global $db;
    if (!$db) {
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($db->connect_error) {
            die('Database Connection Failed: ' . $db->connect_error);
        }
        $db->set_charset('utf8mb4');
    }
    return $db;
}

/**
 * Attempt admin login using username/email and password
 * Returns admin array on success, false on failure
 */
function adminAttemptLogin($identifier, $password) {
    $db = getAdminDB();
    
    // identifier can be username or email
    $sql = "SELECT id, name, email, password, role_id FROM admins 
            WHERE (username = ? OR email = ?) LIMIT 1";
    
    if (!$stmt = $db->prepare($sql)) {
        error_log('Prepare failed: ' . $db->error);
        return false;
    }
    
    $stmt->bind_param('ss', $identifier, $identifier);
    if (!$stmt->execute()) {
        error_log('Execute failed: ' . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Remove password before returning
            unset($row['password']);
            $stmt->close();
            return $row;
        }
    }
    
    $stmt->close();
    return false;
}

/**
 * Login admin: set session variables
 */
function loginAdmin($admin) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Set admin session variables
    $_SESSION['admin_id'] = intval($admin['id']);
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_email'] = $admin['email'];
    // Normalize role_id: accept numeric (1/2) or string ('admin'/'editor')
    $rawRole = $admin['role_id'] ?? null;
    if (is_numeric($rawRole)) {
        $roleId = intval($rawRole);
    } else {
        $roleStr = strtolower(trim((string)$rawRole));
        if ($roleStr === 'admin' || $roleStr === '1') {
            $roleId = 1;
        } elseif ($roleStr === 'editor' || $roleStr === '2') {
            $roleId = 2;
        } else {
            $roleId = 0;
        }
    }
    $_SESSION['admin_role_id'] = $roleId;
    // keep raw role for compatibility with older includes
    $_SESSION['admin_role_raw'] = $rawRole;
    $_SESSION['admin_login_time'] = time();
    $_SESSION['is_admin'] = true;
    
    // Log admin login
    error_log('Admin logged in: ' . $admin['email']);
}

/**
 * Check if admin/editor is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Check if logged-in admin has Admin role (role_id = 1)
 */
function isAdmin() {
    return isAdminLoggedIn() && intval($_SESSION['admin_role_id']) === 1;
}

/**
 * Check if logged-in admin/editor has Editor role (role_id = 2)
 */
function isEditor() {
    return isAdminLoggedIn() && intval($_SESSION['admin_role_id']) === 2;
}

/**
 * Check if logged-in user is admin or editor (either role)
 */
function isAdminOrEditor() {
    return isAdmin() || isEditor();
}

/**
 * Get current admin session info
 */
function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    return array(
        'id' => $_SESSION['admin_id'],
        'name' => $_SESSION['admin_name'],
        'email' => $_SESSION['admin_email'],
        'role_id' => $_SESSION['admin_role_id'],
        'is_admin' => isAdmin(),
        'is_editor' => isEditor()
    );
}

/**
 * Require admin/editor access
 */
function requireAdminAccess() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Require admin or editor access (either role)
 */
function requireAdminOrEditor() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }

    if (!isAdmin() && !isEditor()) {
        // If a logged-in account does not have admin/editor privileges,
        // clear admin session keys and redirect to login so the user can
        // sign in with a correct account. Use flash message if available.
        $loginUrl = SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI']);

        // Clear admin-related session data
        unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_email'], $_SESSION['admin_role_id'], $_SESSION['admin_role_raw'], $_SESSION['admin_login_time'], $_SESSION['is_admin']);

        // Prefer flash message API if present
        if (function_exists('setFlashMessage')) {
            setFlashMessage('Admin or Editor access required. Please sign in with an admin/editor account.', 'warning');
            header('Location: ' . $loginUrl);
            exit;
        }

        // Fallback: redirect with query string message
        $loginUrl .= (strpos($loginUrl, '?') === false ? '?' : '&') . 'error=' . urlencode('Admin or Editor access required');
        header('Location: ' . $loginUrl);
        exit;
    }
}

/**
 * Require admin-only access (role_id = 1)
 */
function requireAdminOnly() {
    if (!isAdmin()) {
        header('HTTP/1.1 403 Forbidden');
        $loginUrl = SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI']);
        echo "<!doctype html><html><head><meta charset=\"utf-8\"><title>403 Forbidden</title></head><body style=\"font-family:Arial,Helvetica,sans-serif;margin:40px;\">";
        echo "<h1>403 Forbidden</h1><p>Admin access is required to view this page.</p>";
        echo "<p><a href=\"{$loginUrl}\">Sign in with an admin account</a></p>";
        echo "</body></html>";
        exit;
    }
}

// Backward-compatible wrapper for older code that calls `requireAdmin()`
function requireAdmin()
{
    requireAdminOnly();
}

?>
    