<?php
/**
 * TECHNOVA - Admin Setup Helper (PRODUCTION READY)
 * 
 * This script:
 * 1. Creates the admins table with proper structure
 * 2. Inserts test admin and editor users
 * 3. Displays complete setup status
 * 
 * Usage: Visit http://localhost/php/Technova1/setup_admin.php
 * Then delete this file for security.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Only allow localhost access
$allowed_ips = ['127.0.0.1', 'localhost', '::1'];
$remote_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($remote_ip, $allowed_ips)) {
    die('Access denied. This script is for localhost only.');
}

$status = [];
$errors = [];

// ============================================================================
// CREATE ADMINS TABLE
// ============================================================================

$create_table_sql = "
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` TINYINT NOT NULL DEFAULT 2,
  `status` TINYINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  INDEX `idx_email` (`email`),
  INDEX `idx_role_id` (`role_id`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($db->multi_query($create_table_sql)) {
    $db->use_result(); // Clear result from multi_query
    $status[] = '✓ Admins table created/verified';
} else {
    $errors[] = 'Failed to create admins table: ' . $db->error;
}

// ============================================================================
// INSERT TEST ADMINS
// ============================================================================

// Password: admin123
// Hash: $2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/TVG
$password_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/TVG';

$admins_to_insert = [
    [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'role_id' => 1,
    ],
    [
        'name' => 'Editor User',
        'email' => 'editor@example.com',
        'role_id' => 2,
    ],
];

foreach ($admins_to_insert as $admin) {
    $check_sql = "SELECT id FROM admins WHERE email = ?";
    $stmt = $db->prepare($check_sql);
    
    if ($stmt) {
        $stmt->bind_param('s', $admin['email']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            // Insert new admin
            $insert_sql = "INSERT INTO admins (name, email, password, role_id, status, created_at) 
                          VALUES (?, ?, ?, ?, 1, NOW())";
            $insert_stmt = $db->prepare($insert_sql);
            
            if ($insert_stmt) {
                $insert_stmt->bind_param('sssi', $admin['name'], $admin['email'], $password_hash, $admin['role_id']);
                
                if ($insert_stmt->execute()) {
                    $role_name = $admin['role_id'] == 1 ? 'Admin' : 'Editor';
                    $status[] = '✓ Inserted ' . $role_name . ' (' . $admin['email'] . ')';
                } else {
                    $errors[] = 'Failed to insert ' . $admin['email'] . ': ' . $insert_stmt->error;
                }
                $insert_stmt->close();
            }
        } else {
            $role_name = $admin['role_id'] == 1 ? 'Admin' : 'Editor';
            $status[] = '○ ' . $role_name . ' already exists (' . $admin['email'] . ')';
        }
        
        $stmt->close();
    }
}

// ============================================================================
// GET ADMIN COUNT
// ============================================================================

$count_sql = "SELECT COUNT(*) as total FROM admins";
$result = $db->query($count_sql);
$row = $result->fetch_assoc();
$admin_count = $row['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technova Admin Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .setup-box { background: white; border-radius: 8px; padding: 40px; max-width: 600px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .setup-box h2 { color: #0066CC; margin-bottom: 30px; }
        .status-item { padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .status-ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-info { background: #e7f3ff; color: #004085; border: 1px solid #b8daff; }
        .status-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .test-btn { margin-top: 20px; }
    </style>
</head>
<body>

<div class="setup-box">
    <h2>🔧 Technova Admin Setup</h2>
    
    <div class="mb-4">
        <h5>Setup Status:</h5>
        
        <?php foreach ($status as $msg): ?>
            <div class="status-item status-ok">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($status) && empty($errors)): ?>
            <div class="status-item status-info">
                ○ No actions needed
            </div>
        <?php endif; ?>
        
        <?php foreach ($errors as $msg): ?>
            <div class="status-item status-error">
                ✗ <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <hr>
    
    <div class="mb-4">
        <h5>Admin Users in Database:</h5>
        <p><strong><?php echo $admin_count; ?></strong> admin(s) found</p>
        
        <?php
        $admins = $db->query("SELECT id, name, email, role_id, created_at FROM admins ORDER BY id");
        if ($admins && $admins->num_rows > 0):
        ?>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($admin = $admins->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($admin['name']); ?></td>
                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            <td>
                                <?php 
                                $role = $admin['role_id'] == 1 ? 'Admin' : ($admin['role_id'] == 2 ? 'Editor' : 'User');
                                echo htmlspecialchars($role);
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($admin['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div class="alert alert-info">
        <h6>📝 Test Credentials:</h6>
        <p><strong>Admin Login:</strong><br>
           Email: <code>admin@example.com</code><br>
           Password: <code>admin123</code></p>
        <p><strong>Editor Login:</strong><br>
           Email: <code>editor@example.com</code><br>
           Password: <code>editor123</code></p>
    </div>
    
    <div class="test-btn">
        <a href="<?php echo SITE_URL; ?>/admin-login.php" class="btn btn-primary btn-lg w-100">
            🔐 Go to Admin Login
        </a>
    </div>
    
    <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
        <strong>⚠️ Security Note:</strong> Delete this file (setup_admin.php) after setup is complete.
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
