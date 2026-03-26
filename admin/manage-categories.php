<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$error = '';
$success = '';

// Handle add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);
    
    if (empty($category_name)) {
        $error = 'Category name is required';
    } else {
        $sql = "INSERT INTO categories (category_name, category_description, icon) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$category_name, $description, $icon])) {
            $success = 'Category added successfully';
        } else {
            $error = 'Failed to add category';
        }
    }
}

// Handle delete category
if (isset($_GET['delete'])) {
    $category_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->execute([$category_id]);
    header('Location: manage-categories.php');
    exit();
}

// Get all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-2">
            <!-- Same admin menu -->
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
            <h2>Manage Categories</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Add Category Form -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Add New Category</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="category_name" class="form-label">Category Name</label>
                                <input type="text" class="form-control" id="category_name" name="category_name" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="icon" class="form-label">Font Awesome Icon</label>
                                <input type="text" class="form-control" id="icon" name="icon" placeholder="fa-code" value="fa-tag">
                                <small class="text-muted">e.g., fa-code, fa-paint-brush, fa-language</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <input type="text" class="form-control" id="description" name="description">
                            </div>
                        </div>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    </form>
                </div>
            </div>
            
            <!-- Categories List -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">All Categories</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Icon</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['category_id']; ?></td>
                                <td><i class="fas <?php echo $category['icon']; ?>"></i></td>
                                <td><?php echo $category['category_name']; ?></td>
                                <td><?php echo $category['category_description']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $category['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo $category['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit-category.php?id=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="?delete=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>