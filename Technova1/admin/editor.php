<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/admin-auth.php';

// Ensure only admin or editor can access
require_admin_or_editor();

$admin = getCurrentAdmin();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editor Dashboard - Technova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f8f9fa}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Technova - Editor</a>
    <div class="d-flex">
      <a class="btn btn-outline-light btn-sm me-2" href="<?php echo SITE_URL; ?>/admin/logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
    <div class="card">
        <div class="card-body">
            <h4>Editor Dashboard</h4>
            <p>Welcome, <?php echo htmlspecialchars($admin['username'] ?? 'Editor'); ?>.</p>
            <p class="text-muted">This is a placeholder editor panel. Editors have CRUD access to products, categories and brands.</p>
        </div>
    </div>
</div>
</body>
</html>
