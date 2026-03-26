<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get user's offered skills
$sql = "SELECT s.*, c.category_name, 
        (SELECT COUNT(*) FROM bookings WHERE skill_id = s.skill_id) as booking_count 
        FROM skills s 
        LEFT JOIN categories c ON s.category_id = c.category_id 
        WHERE s.user_id = ? 
        ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$offered_skills = $stmt->fetchAll();

// Get user's skill requests
$sql = "SELECT sr.*, c.category_name 
        FROM skill_requests sr 
        LEFT JOIN categories c ON sr.category_id = c.category_id 
        WHERE sr.user_id = ? 
        ORDER BY sr.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$skill_requests = $stmt->fetchAll();

// Get user's bookings
$sql = "SELECT b.*, s.title as skill_title, u.full_name as provider_name 
        FROM bookings b 
        JOIN skills s ON b.skill_id = s.skill_id 
        JOIN users u ON s.user_id = u.user_id 
        WHERE b.requester_id = ? OR b.provider_id = ?
        ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $user_id]);
$bookings = $stmt->fetchAll();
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
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="offer-skill.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-plus-circle"></i> Offer a Skill
                    </a>
                    <a href="my-skills.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-list"></i> My Skills
                    </a>
                    <a href="profile.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-edit"></i> Edit Profile
                    </a>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-green text-white">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <p><strong>Skills Offered:</strong> <?php echo count($offered_skills); ?></p>
                    <p><strong>Skills Requested:</strong> <?php echo count($skill_requests); ?></p>
                    <p><strong>Total Bookings:</strong> <?php echo count($bookings); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header bg-green text-white">
                    <h5 class="mb-0">Welcome, <?php echo $_SESSION['full_name']; ?>!</h5>
                </div>
                <div class="card-body">
                    <p>This is your dashboard. Manage your skills and bookings here.</p>
                </div>
            </div>
            
            <!-- Recent Skills -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Your Recent Skills</h5>
                </div>
                <div class="card-body">
                    <?php if (count($offered_skills) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Level</th>
                                        <th>Status</th>
                                        <th>Bookings</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach(array_slice($offered_skills, 0, 5) as $skill): ?>
                                    <tr>
                                        <td><?php echo $skill['title']; ?></td>
                                        <td><?php echo $skill['category_name']; ?></td>
                                        <td><?php echo $skill['skill_level']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $skill['status'] == 'approved' ? 'success' : ($skill['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                                                <?php echo $skill['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $skill['booking_count']; ?></td>
                                        <td>
                                            <a href="edit-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm bg-green text-white">Edit</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">You haven't offered any skills yet.</p>
                        <a href="offer-skill.php" class="btn bg-green text-white">Offer Your First Skill</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Bookings -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Bookings</h5>
                </div>
                <div class="card-body">
                    <?php if (count($bookings) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Skill</th>
                                        <th>Provider</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach(array_slice($bookings, 0, 5) as $booking): ?>
                                    <tr>
                                        <td><?php echo $booking['skill_title']; ?></td>
                                        <td><?php echo $booking['provider_name']; ?></td>
                                        <td><?php echo $booking['booking_date']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                                <?php echo $booking['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No bookings yet.</p>
                        <a href="../skills.php" class="btn bg-green text-white">Browse Skills</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>