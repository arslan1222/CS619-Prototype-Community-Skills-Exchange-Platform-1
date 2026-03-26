<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

// Handle user actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = $_GET['id'];
    
    if ($_GET['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ? AND role != 'admin'");
        $stmt->execute([$user_id]);
    } elseif ($_GET['action'] === 'activate') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } elseif ($_GET['action'] === 'deactivate') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE user_id = ?");
        $stmt->execute([$user_id]);
    }
    
    header('Location: manage-users.php');
    exit();
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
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
            <h2>Manage Users</h2>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">All Users</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['full_name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo $user['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <a href="edit-user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm bg-green text-white">Edit</a>
                                        <?php if ($user['status'] == 'active'): ?>
                                            <a href="?action=deactivate&id=<?php echo $user['user_id']; ?>" class="btn btn-sm bg-green text-white">Deactivate</a>
                                        <?php else: ?>
                                            <a href="?action=activate&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-success">Activate</a>
                                        <?php endif; ?>
                                        <a href="?action=delete&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    <?php endif; ?>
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