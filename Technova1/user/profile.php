<?php
/**
 * User Profile Page
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireCustomer();
$current_user = getCurrentUser();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFFromRequest()) {
        setFlashMessage('Security token expired', 'error');
    } else {
        $first_name = sanitizeInput($_POST['first_name'] ?? '');
        $last_name = sanitizeInput($_POST['last_name'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');
        $city = sanitizeInput($_POST['city'] ?? '');
        $state = sanitizeInput($_POST['state'] ?? '');
        $postal_code = sanitizeInput($_POST['postal_code'] ?? '');
        $country = sanitizeInput($_POST['country'] ?? '');

        if (!$first_name || !$last_name) {
            setFlashMessage('First name and last name are required', 'error');
        } else {
            $stmt = $db->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, address=?, city=?, state=?, postal_code=?, country=? WHERE id=?");
            $stmt->bind_param("ssssssssi", $first_name, $last_name, $phone, $address, $city, $state, $postal_code, $country, $current_user['id']);
            
            if ($stmt->execute()) {
                // Update session
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                setFlashMessage('Profile updated successfully', 'success');
            } else {
                setFlashMessage('Error updating profile', 'error');
            }
        }
    }
}

$page_title = 'My Profile - Technova';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dashboard-sidebar">
                <ul class="sidebar-menu">
                    <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/profile.php" class="active">
                        <i class="fas fa-user"></i> Edit Profile
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/orders.php">
                        <i class="fas fa-shopping-bag"></i> Orders
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/wishlist.php">
                        <i class="fas fa-heart"></i> Wishlist
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/cart.php">
                        <i class="fas fa-shopping-cart"></i> Cart
                    </a></li>
                    <li><a href="<?php echo SITE_URL; ?>/logout.php" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="dashboard-card">
                <h4 class="mb-4">Edit Your Profile</h4>

                <?php displayFlashMessage(); ?>

                <form method="POST">
                    <?php echo getCSRFField(); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" 
                                       value="<?php echo htmlspecialchars($current_user['first_name']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" 
                                       value="<?php echo htmlspecialchars($current_user['last_name']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($current_user['email']); ?>" disabled>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" 
                               value="<?php echo htmlspecialchars($current_user['phone'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" 
                               value="<?php echo htmlspecialchars($current_user['address'] ?? ''); ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" 
                                       value="<?php echo htmlspecialchars($current_user['city'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" name="state" 
                                       value="<?php echo htmlspecialchars($current_user['state'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" class="form-control" name="postal_code" 
                                       value="<?php echo htmlspecialchars($current_user['postal_code'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" name="country" 
                                       value="<?php echo htmlspecialchars($current_user['country'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
