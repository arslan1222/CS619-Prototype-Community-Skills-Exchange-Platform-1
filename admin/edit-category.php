<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$category_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get category data
$stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: manage-categories.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);
    $status = $_POST['status'];
    
    if (empty($category_name)) {
        $error = 'Category name is required';
    } else {
        $sql = "UPDATE categories SET category_name=?, category_description=?, icon=?, status=? WHERE category_id=?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$category_name, $description, $icon, $status, $category_id])) {
            $success = 'Category updated successfully!';
            
            // Refresh category data
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $category = $stmt->fetch();
        } else {
            $error = 'Failed to update category.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-2">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Admin Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="manage-users.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                    <a href="manage-categories.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tags"></i> Manage Categories
                    </a>
                    <a href="manage-skills.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-list"></i> Manage Skills
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Category: <?php echo $category['category_name']; ?></h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo $category['category_name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="<?php echo $category['category_description']; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="icon" class="form-label">Font Awesome Icon</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="<?php echo $category['icon']; ?>" placeholder="fa-code">
                            <small class="text-muted">e.g., fa-code, fa-paint-brush, fa-language</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="active" <?php echo $category['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $category['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Category</button>
                        <a href="manage-categories.php" class="btn btn-secondary">Back to Categories</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>