<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$error = '';
$success = '';

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'];
    $skill_level = $_POST['skill_level'];
    $location = trim($_POST['location']);
    $availability = trim($_POST['availability']);
    $user_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($description) || empty($category_id)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "INSERT INTO skills (user_id, category_id, title, description, skill_level, location, availability) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$user_id, $category_id, $title, $description, $skill_level, $location, $availability])) {
            $success = 'Skill offered successfully! It will be reviewed by admin.';
        } else {
            $error = 'Failed to offer skill. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-green text-white">
                    <h4 class="mb-0">Offer a Skill</h4>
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
                            <label for="title" class="form-label">Skill Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                            <small class="text-muted">e.g., "Web Design Basics", "Italian Cooking Lessons"</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                            <small class="text-muted">Describe what you can teach or offer</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>">
                                        <?php echo $category['category_name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="skill_level" class="form-label">Skill Level</label>
                                <select class="form-control" id="skill_level" name="skill_level">
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Expert">Expert</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location">
                                <small class="text-muted">City or area (leave blank for online)</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="availability" class="form-label">Availability</label>
                                <input type="text" class="form-control" id="availability" name="availability">
                                <small class="text-muted">e.g., "Weekends", "Evenings"</small>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn bg-green text-white">Offer Skill</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>