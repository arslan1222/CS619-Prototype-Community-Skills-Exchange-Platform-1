<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

// Handle skill actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $skill_id = $_GET['id'];
    
    if ($_GET['action'] === 'approve') {
        $stmt = $pdo->prepare("UPDATE skills SET status = 'approved' WHERE skill_id = ?");
        $stmt->execute([$skill_id]);
    } elseif ($_GET['action'] === 'reject') {
        $stmt = $pdo->prepare("UPDATE skills SET status = 'rejected' WHERE skill_id = ?");
        $stmt->execute([$skill_id]);
    } elseif ($_GET['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM skills WHERE skill_id = ?");
        $stmt->execute([$skill_id]);
    }
    
    header('Location: manage-skills.php');
    exit();
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build query based on filter
$sql = "SELECT s.*, u.username, u.full_name, c.category_name 
        FROM skills s 
        JOIN users u ON s.user_id = u.user_id 
        JOIN categories c ON s.category_id = c.category_id";

if ($filter === 'pending') {
    $sql .= " WHERE s.status = 'pending'";
} elseif ($filter === 'approved') {
    $sql .= " WHERE s.status = 'approved'";
} elseif ($filter === 'rejected') {
    $sql .= " WHERE s.status = 'rejected'";
}

$sql .= " ORDER BY s.created_at DESC";

$skills = $pdo->query($sql)->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-1">
            
        </div>
        
        <div class="col-md-10">
            <h2>Manage Skills</h2>
            
            <!-- Filter Tabs -->
            <ul class="nav nav-tabs mt-4">
                <li class="nav-item">
                    <a class="nav-link <?php echo $filter == 'all' ? 'active' : ''; ?>" href="?filter=all">All Skills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $filter == 'pending' ? 'active' : ''; ?>" href="?filter=pending">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $filter == 'approved' ? 'active' : ''; ?>" href="?filter=approved">Approved</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $filter == 'rejected' ? 'active' : ''; ?>" href="?filter=rejected">Rejected</a>
                </li>
            </ul>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Skills List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Provider</th>
                                    <th>Category</th>
                                    <th>Level</th>
                                    <th>Status</th>
                                    <th>Posted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($skills as $skill): ?>
                                <tr>
                                    <td><?php echo $skill['skill_id']; ?></td>
                                    <td><?php echo $skill['title']; ?></td>
                                    <td><?php echo $skill['full_name']; ?> (<?php echo $skill['username']; ?>)</td>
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
                                    <td><?php echo date('Y-m-d', strtotime($skill['created_at'])); ?></td>
                                    <td>
                                        <?php if($skill['status'] == 'pending'): ?>
                                            <a href="?action=approve&id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Approve this skill?')">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                            <a href="?action=reject&id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Reject this skill?')">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
                                        <?php endif; ?>
                                        <a href="?action=delete&id=<?php echo $skill['skill_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this skill?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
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
</div>

<?php include '../includes/footer.php'; ?>