<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="display-4">Welcome to Community Skills Exchange</h1>
            <p class="lead">Share your skills, learn from others, and build community, no money involved!</p>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn bg-green text-white btn-lg">Get Started</a>
                <a href="login.php" class="btn bg-green text-white btn-lg">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Featured Skills -->
    <div class="row mt-5">
        <h2 class="text-center mb-4">Featured Skills</h2>
        <?php
        $sql = "SELECT s.*, u.full_name, u.location, c.category_name 
                FROM skills s 
                JOIN users u ON s.user_id = u.user_id 
                JOIN categories c ON s.category_id = c.category_id 
                WHERE s.status = 'approved' 
                ORDER BY s.created_at DESC 
                LIMIT 6";
        $stmt = $pdo->query($sql);
        while($skill = $stmt->fetch()):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $skill['title']; ?></h5>
                    <p class="card-text"><?php echo substr($skill['description'], 0, 100); ?>...</p>
                    <p><strong>Category:</strong> <?php echo $skill['category_name']; ?></p>
                    <p><strong>Level:</strong> <?php echo $skill['skill_level']; ?></p>
                    <p><strong>Provider:</strong> <?php echo $skill['full_name']; ?></p>
                    <a href="skill-detail.php?id=<?php echo $skill['skill_id']; ?>" class="btn bg-green text-white">View Details</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>