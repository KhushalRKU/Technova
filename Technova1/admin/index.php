<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Require admin or editor
requireAdminOrEditor();

require_once __DIR__ . '/../includes/admin_auth.php';
$admin = getCurrentAdmin();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f8f9fa}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin</a>
    <div class="d-flex">
      <a class="btn btn-outline-light btn-sm me-2" href="<?php echo SITE_URL; ?>/admin/logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
    <div class="card">
        <div class="card-body">
            <h4>Welcome, <?php echo htmlspecialchars(($admin['username'] ?? 'Administrator')); ?></h4>
            <p class="mb-0">This is the admin dashboard. Add links to management pages here.</p>
        </div>
    </div>
</div>
</body>
</html>
