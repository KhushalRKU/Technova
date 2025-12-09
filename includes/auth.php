<?php
/**
 * Authentication Helper Functions
 * Handles user login via users table
 */

if (!defined('DB_HOST')) {
    require_once __DIR__ . '/config.php';
}

function getUserDB() {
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

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']) && isset($_SESSION['is_user']) && $_SESSION['is_user'] === true;
}

/**
 * Attempt user login
 */
function attemptUserLogin($identifier, $password) {
    $db = getUserDB();

    // Adjusted to use first_name, last_name columns
    $sql = "SELECT id, first_name, last_name, email, password 
            FROM users 
            WHERE (email = ? OR username = ?) 
            LIMIT 1";

    if (!$stmt = $db->prepare($sql)) {
        error_log('User login prepare failed: ' . $db->error);
        return false;
    }

    $stmt->bind_param('ss', $identifier, $identifier);

    if (!$stmt->execute()) {
        error_log('User login execute failed: ' . $stmt->error);
        $stmt->close();
        return false;
    }

    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            unset($row['password']);
            // Combine first and last name
            $row['name'] = trim($row['first_name'] . ' ' . $row['last_name']);
            $stmt->close();
            return $row;
        }
    }

    $stmt->close();
    return false;
}

/**
 * Login user: set session variables
 */
function loginUser($user) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = intval($user['id']);
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_login_time'] = time();
    $_SESSION['is_user'] = true;

    error_log('User logged in: ' . $user['email']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email']
    ];
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function requireUserLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function checkSessionTimeout() {
    if (isLoggedIn()) {
        $timeout = SESSION_TIMEOUT;
        $login_time = $_SESSION['user_login_time'] ?? time();
        if (time() - $login_time > $timeout) {
            logoutUser();
            return false;
        }
        $_SESSION['user_login_time'] = time();
    }
    return true;
}

function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCSRFToken($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || empty($token)) return false;
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function getCSRFField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . htmlspecialchars($token) . '">';
}

function verifyCSRFFromRequest() {
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_GET[CSRF_TOKEN_NAME] ?? '';
    return verifyCSRFToken($token);
}

function isCustomer() {
    return isLoggedIn();
}
?>
