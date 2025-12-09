<?php
/**
 * Banner Edit - Handle banner update with image upload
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
$banner = null;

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

// Get banner ID from URL or POST
$banner_id = (int)($_GET['id'] ?? $_POST['banner_id'] ?? 0);

if (!$banner_id) {
    $error = 'Invalid banner ID.';
}

// Fetch banner data
if (!$error) {
    $db = getAdminDB();
    $stmt = $db->prepare("SELECT * FROM banners WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $banner_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $banner = $result->fetch_assoc();
        $stmt->close();

        if (!$banner) {
            $error = 'Banner not found.';
        }
    } else {
        $error = 'Database error: ' . $db->error;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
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
        } else {
            $banner_image_path = $banner['banner_image']; // Keep existing image by default

            // Handle file upload if new image provided
            if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['banner_image']['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Image upload failed. Please try again.';
                } else {
                    // Handle new file upload
                    $upload_dir = $projectRoot . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'banners';
                    
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $file = $_FILES['banner_image'];
                    $file_name = $file['name'];
                    $file_tmp = $file['tmp_name'];
                    $file_size = $file['size'];

                    // Validate file
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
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
                            // Delete old image if exists
                            $old_image_path = $projectRoot . DIRECTORY_SEPARATOR . $banner['banner_image'];
                            if (file_exists($old_image_path)) {
                                @unlink($old_image_path);
                            }

                            $banner_image_path = 'uploads/banners/' . $unique_filename;
                        } else {
                            $error = 'Failed to upload file. Please check folder permissions.';
                        }
                    }
                }
            }

            // Update database if no errors
            if (!$error) {
                $db = getAdminDB();
                $sql = "UPDATE banners SET banner_title = ?, banner_image = ?, banner_url = ?, 
                        banner_text = ?, position = ?, is_active = ? WHERE id = ?";
                
                if ($stmt = $db->prepare($sql)) {
                    $stmt->bind_param('ssssiii', $banner_title, $banner_image_path, $banner_url, $banner_text, $position, $is_active, $banner_id);
                    
                    if ($stmt->execute()) {
                        $success = 'Banner updated successfully!';
                        // Refresh banner data
                        $stmt2 = $db->prepare("SELECT * FROM banners WHERE id = ? LIMIT 1");
                        $stmt2->bind_param('i', $banner_id);
                        $stmt2->execute();
                        $result = $stmt2->get_result();
                        $banner = $result->fetch_assoc();
                        $stmt2->close();
                    } else {
                        $error = 'Database error: ' . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $error = 'Database error: ' . $db->error;
                }
            }
        }
    }
}

$page_title = 'Edit Banner - Admin - Technova';
include dirname($configPath) . DIRECTORY_SEPARATOR . 'header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2 class="mb-0">Edit Banner</h2>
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

    <?php if ($banner): ?>
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Banner Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" action="">
                        <?php echo getCSRFField(); ?>
                        <input type="hidden" name="banner_id" value="<?php echo $banner['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="banner_title" class="form-label">Banner Title *</label>
                            <input type="text" class="form-control" id="banner_title" name="banner_title" 
                                   value="<?php echo htmlspecialchars($banner['banner_title']); ?>" 
                                   required maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label for="banner_image" class="form-label">Banner Image</label>
                            <?php if ($banner['banner_image']): ?>
                                <div class="mb-2">
                                    <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($banner['banner_image']); ?>" 
                                         alt="Current Banner" style="max-width: 300px; height: auto;">
                                    <p class="text-muted small">Current image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="banner_image" name="banner_image" 
                                   accept="image/jpeg,image/png,image/gif,image/webp">
                            <small class="text-muted">Upload a new image to replace (JPG, PNG, GIF, WebP - Max 5MB)</small>
                        </div>

                        <div class="mb-3">
                            <label for="banner_url" class="form-label">Banner URL</label>
                            <input type="url" class="form-control" id="banner_url" name="banner_url" 
                                   value="<?php echo htmlspecialchars($banner['banner_url'] ?? ''); ?>" 
                                   placeholder="https://example.com">
                        </div>

                        <div class="mb-3">
                            <label for="banner_text" class="form-label">Banner Text</label>
                            <textarea class="form-control" id="banner_text" name="banner_text" rows="3" maxlength="500"><?php echo htmlspecialchars($banner['banner_text'] ?? ''); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="number" class="form-control" id="position" name="position" 
                                           value="<?php echo htmlspecialchars($banner['position']); ?>" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               <?php echo $banner['is_active'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Banner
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
    <?php endif; ?>
</div>

<?php include dirname($configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>
