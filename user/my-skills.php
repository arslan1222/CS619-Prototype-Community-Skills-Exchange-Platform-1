<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Handle delete skill
if (isset($_GET['delete'])) {
    $skill_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE skill_id = ? AND user_id = ?");
    $stmt->execute([$skill_id, $user_id]);
    header('Location: my-skills.php');
    exit();
}

// Get user's skills
$sql = "SELECT s.*, c.category_name, 
        (SELECT COUNT(*) FROM bookings WHERE skill_id = s.skill_id) as booking_count 
        FROM skills s 
        LEFT JOIN categories c ON s.category_id = c.category_id 
        WHERE s.user_id = ? 
        ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$skills = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-green text-white">
                    <h5 class="mb-0">User Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="profile.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-edit"></i> Edit Profile
                    </a>
                    <a href="offer-skill.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-plus-circle"></i> Offer a Skill
                    </a>
                    <a href="my-skills.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-list"></i> My Skills
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-green text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">My Offered Skills</h4>
                    <a href="offer-skill.php" class="btn btn-light btn-sm">Offer New Skill</a>
                </div>
                <div class="card-body">
                    <?php if (count($skills) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Level</th>
                                        <th>Status</th>
                                        <th>Bookings</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($skills as $skill): ?>
                                    <tr>
                                        <td><?php echo $skill['title']; ?></td>
                                        <td><?php echo $skill['category_name']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $skill['skill_level'] == 'Beginner' ? 'success' : 
                                                    ($skill['skill_level'] == 'Intermediate' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo $skill['skill_level']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $skill['status'] == 'approved' ? 'success' : 
                                                    ($skill['status'] == 'pending' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo $skill['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $skill['booking_count']; ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($skill['created_at'])); ?></td>
                                        <td>
                                            <a href="edit-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm bg-green text-white">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?php echo $skill['skill_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this skill?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center">You haven't offered any skills yet.</p>
                        <div class="text-center">
                            <a href="offer-skill.php" class="btn bg-green text-white">Offer Your First Skill</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>