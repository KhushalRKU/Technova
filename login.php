<?php
/**
 * Combined Login Page - User & Admin
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin_auth.php';

// If user already logged in, redirect to user dashboard
if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/user/dashboard.php');
    exit;
}

// If admin already logged in, redirect to admin dashboard
if (isAdminLoggedIn()) {
    $admin = getCurrentAdmin();
    if ($admin['is_admin']) {
        header('Location: ' . SITE_URL . '/admin/dashboard.php');
    } else {
        header('Location: ' . SITE_URL . '/admin/editor.php');
    }
    exit;
}

// Get flash message if any
$flash = getFlashMessage() ?? [];
$message = $flash['message'] ?? null;
$msgType = $flash['type'] ?? 'info';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Technova Electronics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
            margin: 20px;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .login-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .login-body {
            display: flex;
            min-height: 400px;
        }
        .login-form {
            flex: 1;
            padding: 40px;
            border-right: 1px solid #e0e0e0;
        }
        .login-form h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #333;
        }
        .admin-form {
            flex: 1;
            padding: 40px;
            background: #f9f9f9;
        }
        .admin-form h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        .btn-admin-login {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .btn-admin-login:hover {
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
            color: white;
            text-decoration: none;
        }
        .alert {
            margin-bottom: 20px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
        }
        .form-check {
            margin-bottom: 20px;
        }
        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .form-check-label {
            cursor: pointer;
            margin-left: 8px;
        }
        .text-muted-sm {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }
        .admin-hint {
            font-size: 12px;
            color: #666;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .login-body {
                flex-direction: column;
                min-height: auto;
            }
            .login-form, .admin-form {
                border-right: none;
                border-bottom: 1px solid #e0e0e0;
                padding: 30px;
            }
            .admin-form {
                border-right: none;
                border-bottom: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🚀 Technova</h1>
            <p>Premium Electronics E-Commerce Platform</p>
        </div>

        <div class="login-body">
            <!-- USER LOGIN FORM -->
            <div class="login-form">
                <h3>Customer Login</h3>

                <?php if ($message && $msgType === 'danger'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error:</strong> <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo SITE_URL; ?>/user-login-process.php">
                    <?php echo getCSRFField(); ?>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="customer@example.com" required autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me for 30 days
                        </label>
                    </div>

                    <button type="submit" class="btn btn-login">Sign In</button>

                    <p class="text-muted-sm text-center" style="margin-top: 15px;">
                        Don't have an account? <a href="<?php echo SITE_URL; ?>/register.php" style="color: #667eea; text-decoration: none;">Register here</a>
                    </p>
                </form>
            </div>

            <!-- ADMIN LOGIN FORM -->
            <div class="admin-form">
                <h3>Administrator Access</h3>
                <p class="admin-hint">Admin & Editor login</p>

                <?php if ($message && $msgType === 'danger'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error:</strong> <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo SITE_URL; ?>/admin-login-process.php">
                    <?php echo getCSRFField(); ?>

                    <div class="form-group">
                        <label>Username or Email</label>
                        <input type="text" name="admin_username" placeholder="admin" required autocomplete="username">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="admin_password" placeholder="Password" required autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-login btn-admin-login">Admin Sign In</button>

                    <p class="text-muted-sm text-center" style="margin-top: 10px;">
                        Demo: admin / admin123
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

