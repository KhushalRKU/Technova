<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    if (isAdmin() || isEditor()) {
        redirect(SITE_URL . '/admin/dashboard.php');
    } else {
        redirect(SITE_URL . '/user/dashboard.php');
    }
}

// Preserve optional `next` parameter (used when admin pages redirect here)
$next = $_GET['next'] ?? ($_POST['next'] ?? '');

$errors = ['user' => '', 'admin' => ''];

// Determine which form submitted by hidden field 'form_type' => 'user' | 'admin'
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFFromRequest()) {
        $errors['user'] = 'Security token expired. Please try again.';
        $errors['admin'] = 'Security token expired. Please try again.';
    } else {
        $form = $_POST['form_type'] ?? 'user';

        if ($form === 'user') {
            $email = sanitizeEmail($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if (!$email || !$password) {
                $errors['user'] = 'Email and password are required';
            } elseif (!validateEmail($email)) {
                $errors['user'] = 'Invalid email format';
            } else {
                $user = attemptLogin($email, $password);
                if (!$user) {
                    $errors['user'] = 'Invalid credentials or account disabled';
                } else {
                    loginUser($user);
                    if ($remember) setcookie('remember_email', $email, time() + 86400 * 30, '/');
                    setFlashMessage('Login successful! Welcome back.', 'success');

                    // Redirect by role
                    if (intval($user['role_id']) === 1 || intval($user['role_id']) === 2) {
                        redirect(SITE_URL . '/admin/dashboard.php');
                    } else {
                        redirect(SITE_URL . '/user/dashboard.php');
                    }
                }
            }
        } else { // admin form
            $username = trim($_POST['admin_username'] ?? '');
            $password = $_POST['admin_password'] ?? '';

            if (!$username || !$password) {
                $errors['admin'] = 'Username and password are required';
            } else {
                $admin = adminAttemptLogin($username, $password);
                if (!$admin) {
                    $errors['admin'] = 'Invalid admin credentials';
                } else {
                    // login admin and redirect based on role
                    loginAdmin($admin);
                    if (strtolower($admin['role']) === 'admin') {
                        redirect(SITE_URL . '/admin/dashboard.php');
                    } else {
                        redirect(SITE_URL . '/admin/editor-dashboard.php');
                    }
                }
            }
        }
    }
}

$page_title = 'Login - Technova';
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <img src="<?php echo SITE_URL; ?>/assets/img/logo.svg" alt="Technova Electronics Store" height="60" class="me-2">
            <h1 class="d-inline-block align-middle ms-2">Technova</h1>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <!-- User login (left) -->
                        <div class="col-md-7 p-4">
                            <h3 class="mb-3">Customer Login</h3>
                            <?php if ($errors['user']): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($errors['user']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="<?php echo SITE_URL; ?>/user-login.php" onsubmit="return validateLoginForm();">
                                <?php echo getCSRFField(); ?>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?php echo isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                    <a href="#">Forgot?</a>
                                </div>
                                <button class="btn btn-primary w-100">Sign in</button>
                            </form>
                        </div>

                        <!-- Admin login (right) -->
                        <div class="col-md-5 bg-light p-4 border-start">
                            <h4 class="mb-3">Administrator Login</h4>
                            <p class="text-muted small">Sign in with your admin or editor account</p>
                            <?php if ($errors['admin']): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($errors['admin']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin-login.php">
                                <?php echo getCSRFField(); ?>
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="admin_username" class="form-control" placeholder="admin username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="admin_password" class="form-control" placeholder="Password" required>
                                </div>
                                <button class="btn btn-dark w-100">Admin Sign in</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
