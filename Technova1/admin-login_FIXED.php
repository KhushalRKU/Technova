<?php
/**
 * Admin Login Page (FIXED VERSION)
 * 
 * Handles admin authentication with:
 * - CSRF token validation
 * - Email or name lookup
 * - Password verification with bcrypt
 * - Role validation (admin=1, editor=2)
 * - Secure session handling
 * - Proper redirects (no loops)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin_auth.php';

// ============================================================================
// REDIRECT IF ALREADY LOGGED IN
// ============================================================================

if (isLoggedIn()) {
    // Already logged in as user or admin
    if (isAdminOrEditor()) {
        // Redirect to admin dashboard
        header('Location: ' . SITE_URL . '/admin/index.php');
        exit;
    } else {
        // Regular user, redirect to user dashboard
        header('Location: ' . SITE_URL . '/user/dashboard.php');
        exit;
    }
}

// ============================================================================
// HANDLE LOGIN FORM SUBMISSION
// ============================================================================

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. CSRF Token Validation
    if (!verifyCSRFFromRequest()) {
        $error = 'Security token expired. Please try again.';
    } else {
        // 2. Get form inputs
        $email_or_name = trim($_POST['admin_email'] ?? $_POST['admin_username'] ?? '');
        $password = $_POST['admin_password'] ?? '';
        
        // 3. Validate inputs
        if (empty($email_or_name)) {
            $error = 'Email or username is required.';
        } elseif (empty($password)) {
            $error = 'Password is required.';
        } else {
            // 4. Attempt login
            $admin = adminAttemptLogin($email_or_name, $password);
            
            if ($admin === false) {
                // Login failed
                $error = 'Invalid email, username, or password.';
            } elseif (!isset($admin['role_id']) || !in_array(intval($admin['role_id']), [1, 2], true)) {
                // Invalid role
                $error = 'Your account does not have admin access.';
            } else {
                // 5. Login successful - set session
                if (loginAdmin($admin)) {
                    $success = 'Login successful! Redirecting...';
                    
                    // Redirect to admin dashboard
                    header('Location: ' . SITE_URL . '/admin/index.php');
                    exit;
                } else {
                    $error = 'Login failed. Please try again.';
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Technova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #0066CC 0%, #004499 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .login-header h2 {
            margin: 0;
            font-weight: 600;
        }
        .login-body {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-control:focus {
            border-color: #0066CC;
            box-shadow: 0 0 0 3px rgba(0,102,204,0.1);
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #0066CC;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #004499;
        }
        .alert {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 4px;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        .login-footer a {
            color: #0066CC;
            text-decoration: none;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <h2>Technova Admin</h2>
        <p style="margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">Administrator Login</p>
    </div>
    
    <div class="login-body">
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo SITE_URL; ?>/admin-login.php">
            
            <!-- CSRF Token (REQUIRED) -->
            <?php echo getCSRFField(); ?>
            
            <!-- Email or Username -->
            <div class="form-group">
                <label class="form-label">Email or Username</label>
                <input type="text" name="admin_email" class="form-control" 
                       placeholder="Enter email or username" required autofocus>
            </div>
            
            <!-- Password -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="admin_password" class="form-control" 
                       placeholder="Enter password" required>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-login">Sign In</button>
            
        </form>
        
        <div class="login-footer">
            <p>
                <a href="<?php echo SITE_URL; ?>/login.php">Customer Login</a> | 
                <a href="<?php echo SITE_URL; ?>">Back to Home</a>
            </p>
        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
