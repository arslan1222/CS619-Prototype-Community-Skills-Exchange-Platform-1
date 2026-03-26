<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

// Get statistics
$stats = [];

// Total users
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'");
$stats['users'] = $stmt->fetch()['count'];

// Total skills
$stmt = $pdo->query("SELECT COUNT(*) as count FROM skills");
$stats['skills'] = $stmt->fetch()['count'];

// Pending skills
$stmt = $pdo->query("SELECT COUNT(*) as count FROM skills WHERE status = 'pending'");
$stats['pending_skills'] = $stmt->fetch()['count'];

// Total categories
$stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
$stats['categories'] = $stmt->fetch()['count'];

// Total bookings
$stmt = $pdo->query("SELECT COUNT(*) as count FROM bookings");
$stats['bookings'] = $stmt->fetch()['count'];

// Recent users
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent skills
$recent_skills = $pdo->query("
    SELECT s.*, u.username, c.category_name 
    FROM skills s 
    JOIN users u ON s.user_id = u.user_id 
    JOIN categories c ON s.category_id = c.category_id 
    ORDER BY s.created_at DESC LIMIT 5
")->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-1">
            
        </div>
        
        <div class="col-md-10">
            <h2>Admin Dashboard</h2>
            
            <!-- Statistics Cards -->
            <div class="row mt-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-green text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <h2><?php echo $stats['users']; ?></h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-green text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Skills</h5>
                            <h2><?php echo $stats['skills']; ?></h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-green text-white">
                        <div class="card-body">
                            <h5 class="card-title">Pending Skills</h5>
                            <h2><?php echo $stats['pending_skills']; ?></h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-green text-white">
                        <div class="card-body">
                            <h5 class="card-title">Categories</h5>
                            <h2><?php echo $stats['categories']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Users -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Users</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_users as $user): ?>
                            <tr>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['full_name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['role']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <a href="edit-user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm bg-green text-white">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Recent Skills -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Skills</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Provider</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Posted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_skills as $skill): ?>
                            <tr>
                                <td><?php echo $skill['title']; ?></td>
                                <td><?php echo $skill['username']; ?></td>
                                <td><?php echo $skill['category_name']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $skill['status'] == 'approved' ? 'success' : ($skill['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                                        <?php echo $skill['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($skill['created_at'])); ?></td>
                                <td>
                                    <a href="manage-skills.php?action=approve&id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm bg-green text-white">Approve</a>
                                    <a href="manage-skills.php?action=reject&id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm btn-danger">Reject</a>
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