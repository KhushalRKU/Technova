<?php
// Admin Banners - Fully Fixed CRUD File

// Correct include path
$projectRoot = realpath(__DIR__ . '/..');
$configPath = $projectRoot . '/includes/config.php';

require_once $configPath;
require_once $projectRoot . '/includes/database.php';
require_once $projectRoot . '/includes/functions.php';
require_once $projectRoot . '/includes/auth.php';
require_once $projectRoot . '/includes/admin_auth.php';

requireAdmin();

// ----------------------------------------------------
// Handle ADD Banner
// ----------------------------------------------------
if (isset($_POST['action']) && $_POST['action'] === 'add_banner') {

    $title = trim($_POST['banner_title']);
    $position = intval($_POST['position']);
    $status = isset($_POST['is_active']) ? 1 : 0;

    // Image Upload
    $image_name = null;

    if (!empty($_FILES['banner_image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['banner_image']['name']);
        $upload_path = $projectRoot . "/uploads/banners/" . $image_name;

        if (!move_uploaded_file($_FILES['banner_image']['tmp_name'], $upload_path)) {
            die("Image upload failed.");
        }
    }

    $stmt = $db->prepare("INSERT INTO banners (banner_title, banner_image, position, is_active) 
                          VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $title, $image_name, $position, $status);
    $stmt->execute();

    header("Location: banners.php?msg=Banner+Added");
    exit;
}

// ----------------------------------------------------
// Handle DELETE Banner
// ----------------------------------------------------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Get old image
    $old = $db->query("SELECT banner_image FROM banners WHERE id=$id")->fetch_assoc();

    if ($old && $old['banner_image']) {
        $filePath = $projectRoot . "/uploads/banners/" . $old['banner_image'];
        if (file_exists($filePath)) unlink($filePath);
    }

    $db->query("DELETE FROM banners WHERE id=$id");

    header("Location: banners.php?msg=Banner+Deleted");
    exit;
}

// ----------------------------------------------------
// Handle UPDATE Banner
// ----------------------------------------------------
if (isset($_POST['action']) && $_POST['action'] === 'update_banner') {
    $id = intval($_POST['id']);
    $title = trim($_POST['banner_title']);
    $position = intval($_POST['position']);
    $status = isset($_POST['is_active']) ? 1 : 0;

    // Old image
    $old = $db->query("SELECT banner_image FROM banners WHERE id=$id")->fetch_assoc();
    $image_name = $old['banner_image'];

    // New image upload
    if (!empty($_FILES['banner_image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['banner_image']['name']);
        $upload_path = $projectRoot . "/uploads/banners/" . $image_name;

        move_uploaded_file($_FILES['banner_image']['tmp_name'], $upload_path);

        // Delete old
        if ($old['banner_image']) {
            $oldPath = $projectRoot . "/uploads/banners/" . $old['banner_image'];
            if (file_exists($oldPath)) unlink($oldPath);
        }
    }

    $stmt = $db->prepare("UPDATE banners SET banner_title=?, banner_image=?, position=?, is_active=? WHERE id=?");
    $stmt->bind_param("ssiii", $title, $image_name, $position, $status, $id);
    $stmt->execute();

    header("Location: banners.php?msg=Banner+Updated");
    exit;
}

// ----------------------------------------------------
// MAIN LIST VIEW
// ----------------------------------------------------
$banners = $db->query("SELECT * FROM banners ORDER BY position ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = "Banners - Admin";
include $projectRoot . '/includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="admin-header">
        <h2>Banners</h2>
        <a href="banners.php?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add Banner</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success mt-2"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="mt-4">
        <?php if (isset($_GET['action']) && $_GET['action'] == 'add'): ?>

            <!-- ADD FORM -->
            <h4>Add Banner</h4>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_banner">

                <div class="mb-3">
                    <label>Banner Title</label>
                    <input type="text" name="banner_title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Position</label>
                    <input type="number" name="position" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Banner Image</label>
                    <input type="file" name="banner_image" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>
                        <input type="checkbox" name="is_active" checked> Active
                    </label>
                </div>

                <button class="btn btn-success">Save</button>
            </form>

        <?php elseif (isset($_GET['edit'])):

            // FETCH DATA FOR EDIT
            $id = intval($_GET['edit']);
            $data = $db->query("SELECT * FROM banners WHERE id=$id")->fetch_assoc();
        ?>

            <!-- EDIT FORM -->
            <h4>Edit Banner</h4>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_banner">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <div class="mb-3">
                    <label>Banner Title</label>
                    <input type="text" name="banner_title" class="form-control"
                           value="<?php echo $data['banner_title']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Position</label>
                    <input type="number" name="position" class="form-control"
                           value="<?php echo $data['position']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Replace Image</label>
                    <input type="file" name="banner_image" class="form-control">
                </div>

                <p>Current Image:</p>
                <?php if ($data['banner_image']): ?>
                    <img src="../uploads/banners/<?php echo $data['banner_image']; ?>" 
                         width="200" class="mb-3">
                <?php endif; ?>

                <div class="mb-3">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo $data['is_active'] ? "checked" : ""; ?>>
                        Active
                    </label>
                </div>

                <button class="btn btn-primary">Update</button>
            </form>

        <?php else: ?>

            <!-- LIST TABLE -->
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Image</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($banners as $b): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['banner_title']); ?></td>
                        <td><?php echo $b['position']; ?></td>
                        <td><?php echo $b['is_active'] ? 'Active' : 'Inactive'; ?></td>
                        <td>
                            <?php if ($b['banner_image']): ?>
                                <img src="../uploads/banners/<?php echo $b['banner_image']; ?>" width="120">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="banners.php?edit=<?php echo $b['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="banners.php?delete=<?php echo $b['id']; ?>" 
                               onclick="return confirm('Delete banner?');"
                               class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>
</div>

<?php include $projectRoot . '/includes/footer.php'; ?>
