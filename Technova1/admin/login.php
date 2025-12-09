<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/admin_auth.php';

// If already logged in and an admin/editor, go to dashboard
if (isLoggedIn() && (isAdmin() || isEditor())) {
    header('Location: ' . SITE_URL . '/admin/index.php');
    exit;
}

$errors = [];
$next = $_GET['next'] ?? $_POST['next'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFFromRequest()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $errors[] = 'Email and password are required.';
        } else {
            $user = attemptAdminLogin($email, $password);
            if ($user) {
                // only allow admin/editor access here
                if (intval($user['role_id']) !== 1 && intval($user['role_id']) !== 2) {
                    $errors[] = 'No admin access';
                } else {
                    loginUser($user);
                    // redirect to next if internal and safe
                    if (!empty($next)) {
                        $decoded = urldecode($next);
                        if (strpos($decoded, '/') === 0) {
                            header('Location: ' . SITE_URL . $decoded);
                            exit;
                        }
                    }
                    header('Location: ' . SITE_URL . '/admin/index.php');
                    exit;
                }
            } else {
                $errors[] = 'Invalid credentials';
            }
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f8f9fa}</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3">Admin Login</h4>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="post" autocomplete="off">
                        <?php echo getCSRFField(); ?>
                        <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary">Sign In</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
