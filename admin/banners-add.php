<?php
/**
 * Banner Add - Handle banner creation with image upload
 */

// Resolve includes path robustly
$projectRoot = realpath(__DIR__ . '/..'); // Technova1 folder
$configPath = $projectRoot ? $projectRoot . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'config.php' : __DIR__ . '/../../includes/config.php';
if (!file_exists($configPath)) {
    $alt = realpath(__DIR__ . '/../../includes/config.php');
    if ($alt && file_exists($alt)) {
        $configPath = $alt;
    } else {
        http_response_code(500);
        echo "<h3>Configuration file not found.</h3>\n";
        exit;
    }
}

require_once $configPath;
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'database.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'functions.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'auth.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'admin_auth.php';

requireAdmin();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFFromRequest()) {
        $error = 'Security token invalid or expired. Please try again.';
    } else {
        // Sanitize inputs
        $banner_title = sanitizeInput($_POST['banner_title'] ?? '');
        $banner_url = sanitizeInput($_POST['banner_url'] ?? '');
        $banner_text = sanitizeInput($_POST['banner_text'] ?? '');
        $position = (int)($_POST['position'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        // Validate required fields
        if (empty($banner_title)) {
            $error = 'Banner title is required.';
        } elseif (!isset($_FILES['banner_image']) || $_FILES['banner_image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Banner image is required and must be uploaded successfully.';
        } else {
            // Handle file upload
            $upload_dir = $projectRoot . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'banners';
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file = $_FILES['banner_image'];
            $file_name = $file['name'];
            $file_tmp = $file['tmp_name'];
            $file_size = $file['size'];
            $file_type = $file['type'];

            // Validate file
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_extensions)) {
                $error = 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.';
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
                $error = 'File size exceeds 5MB limit.';
            } else {
                // Generate unique filename
                $unique_filename = 'banner_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
                $upload_path = $upload_dir . DIRECTORY_SEPARATOR . $unique_filename;

                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Insert into database
                    $db = getAdminDB();
                    $sql = "INSERT INTO banners (banner_title, banner_image, banner_url, banner_text, position, is_active) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    
                    if ($stmt = $db->prepare($sql)) {
                        // Store relative path for database
                        $banner_image_path = 'uploads/banners/' . $unique_filename;
                        
                        $stmt->bind_param('ssssii', $banner_title, $banner_image_path, $banner_url, $banner_text, $position, $is_active);
                        
                        if ($stmt->execute()) {
                            $success = 'Banner added successfully!';
                            // Clear form
                            $_POST = [];
                        } else {
                            $error = 'Database error: ' . $stmt->error;
                            // Delete uploaded file on DB error
                            @unlink($upload_path);
                        }
                        $stmt->close();
                    } else {
                        $error = 'Database error: ' . $db->error;
                        @unlink($upload_path);
                    }
                } else {
                    $error = 'Failed to upload file. Please check folder permissions.';
                }
            }
        }
    }
}

// Helper function to get DB connection
function getAdminDB() {
    static $db;
    if (!$db) {
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($db->connect_error) {
            die('Database Connection Failed: ' . $db->connect_error);
        }
        $db->set_charset('utf8mb4');
    }
    return $db;
}

$page_title = 'Add Banner - Admin - Technova';
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2 class="mb-0">Add Banner</h2>
        <a href="<?php echo SITE_URL; ?>/admin/banners.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success:</strong> <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Banner Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" action="">
                        <?php echo getCSRFField(); ?>
                        
                        <div class="mb-3">
                            <label for="banner_title" class="form-label">Banner Title *</label>
                            <input type="text" class="form-control" id="banner_title" name="banner_title" 
                                   value="<?php echo htmlspecialchars($_POST['banner_title'] ?? ''); ?>" 
                                   required maxlength="255">
                            <small class="text-muted">e.g., Summer Sale 2024</small>
                        </div>

                        <div class="mb-3">
                            <label for="banner_image" class="form-label">Banner Image *</label>
                            <input type="file" class="form-control" id="banner_image" name="banner_image" 
                                   accept="image/jpeg,image/png,image/gif,image/webp" required>
                            <small class="text-muted">Supported: JPG, PNG, GIF, WebP (Max 5MB)</small>
                        </div>

                        <div class="mb-3">
                            <label for="banner_url" class="form-label">Banner URL</label>
                            <input type="url" class="form-control" id="banner_url" name="banner_url" 
                                   value="<?php echo htmlspecialchars($_POST['banner_url'] ?? ''); ?>" 
                                   placeholder="https://example.com">
                            <small class="text-muted">Where the banner links to (optional)</small>
                        </div>

                        <div class="mb-3">
                            <label for="banner_text" class="form-label">Banner Text</label>
                            <textarea class="form-control" id="banner_text" name="banner_text" rows="3" maxlength="500"><?php echo htmlspecialchars($_POST['banner_text'] ?? ''); ?></textarea>
                            <small class="text-muted">Description or promotional text (optional)</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="number" class="form-control" id="position" name="position" 
                                           value="<?php echo htmlspecialchars($_POST['position'] ?? '0'); ?>" min="0">
                                    <small class="text-muted">Lower number = higher priority</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               <?php echo (isset($_POST['is_active']) || true) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Add Banner
                            </button>
                            <a href="<?php echo SITE_URL; ?>/admin/banners.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
