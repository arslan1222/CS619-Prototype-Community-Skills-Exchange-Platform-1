<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$skill_id = isset($_GET['id']) ? $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Verify skill belongs to user
$stmt = $pdo->prepare("SELECT * FROM skills WHERE skill_id = ? AND user_id = ?");
$stmt->execute([$skill_id, $user_id]);
$skill = $stmt->fetch();

if (!$skill) {
    header('Location: my-skills.php');
    exit();
}

$error = '';
$success = '';

// Get categories
$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'];
    $skill_level = $_POST['skill_level'];
    $location = trim($_POST['location']);
    $availability = trim($_POST['availability']);
    
    if (empty($title) || empty($description) || empty($category_id)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "UPDATE skills SET category_id=?, title=?, description=?, skill_level=?, location=?, availability=? WHERE skill_id=? AND user_id=?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$category_id, $title, $description, $skill_level, $location, $availability, $skill_id, $user_id])) {
            $success = 'Skill updated successfully!';
            
            // Refresh skill data
            $stmt = $pdo->prepare("SELECT * FROM skills WHERE skill_id = ? AND user_id = ?");
            $stmt->execute([$skill_id, $user_id]);
            $skill = $stmt->fetch();
        } else {
            $error = 'Failed to update skill. Please try again.';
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
                    <h4 class="mb-0">Edit Skill</h4>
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
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $skill['title']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo $skill['description']; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>" <?php echo $skill['category_id'] == $category['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo $category['category_name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="skill_level" class="form-label">Skill Level</label>
                                <select class="form-control" id="skill_level" name="skill_level">
                                    <option value="Beginner" <?php echo $skill['skill_level'] == 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="Intermediate" <?php echo $skill['skill_level'] == 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="Expert" <?php echo $skill['skill_level'] == 'Expert' ? 'selected' : ''; ?>>Expert</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" value="<?php echo $skill['location']; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="availability" class="form-label">Availability</label>
                                <input type="text" class="form-control" id="availability" name="availability" value="<?php echo $skill['availability']; ?>">
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>Status:</strong> <?php echo $skill['status']; ?> - 
                            <?php if($skill['status'] == 'pending'): ?>
                                Your skill is pending admin approval.
                            <?php elseif($skill['status'] == 'approved'): ?>
                                Your skill is approved and visible to others.
                            <?php elseif($skill['status'] == 'rejected'): ?>
                                Your skill was rejected. Please review and resubmit.
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn bg-green text-white">Update Skill</button>
                        <a href="my-skills.php" class="btn btn-secondary">Back to My Skills</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>