<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$skill_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get skill details
$sql = "SELECT s.*, u.user_id as provider_id, u.full_name, u.username, u.email, u.phone, u.location as user_location, u.bio as user_bio, 
        c.category_name 
        FROM skills s 
        JOIN users u ON s.user_id = u.user_id 
        JOIN categories c ON s.category_id = c.category_id 
        WHERE s.skill_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$skill_id]);
$skill = $stmt->fetch();

if (!$skill) {
    header('Location: skills.php');
    exit();
}

// Get provider's other skills
$sql = "SELECT skill_id, title FROM skills WHERE user_id = ? AND skill_id != ? AND status = 'approved' LIMIT 3";
$stmt = $pdo->prepare($sql);
$stmt->execute([$skill['user_id'], $skill_id]);
$other_skills = $stmt->fetchAll();

// Get reviews for provider
$sql = "SELECT r.*, u.full_name as reviewer_name, b.skill_id 
        FROM reviews r 
        JOIN bookings b ON r.booking_id = b.booking_id 
        JOIN users u ON r.reviewer_id = u.user_id 
        WHERE r.reviewee_id = ? 
        ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$skill['user_id']]);
$reviews = $stmt->fetchAll();

// Calculate average rating
$avg_rating = 0;
if (count($reviews) > 0) {
    $total = 0;
    foreach ($reviews as $review) {
        $total += $review['rating'];
    }
    $avg_rating = round($total / count($reviews), 1);
}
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
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-green text-white">
                    <h4 class="mb-0"><?php echo $skill['title']; ?></h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-green"><?php echo $skill['category_name']; ?></span>
                        <span class="badge bg-info"><?php echo $skill['skill_level']; ?></span>
                        <span class="badge bg-<?php echo $skill['status'] == 'approved' ? 'success' : 'warning'; ?>">
                            <?php echo $skill['status']; ?>
                        </span>
                    </div>
                    
                    <h5>Description</h5>
                    <p class="lead"><?php echo nl2br($skill['description']); ?></p>
                    
                    <?php if($skill['location']): ?>
                    <p><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> <?php echo $skill['location']; ?></p>
                    <?php endif; ?>
                    
                    <?php if($skill['availability']): ?>
                    <p><strong><i class="fas fa-clock"></i> Availability:</strong> <?php echo $skill['availability']; ?></p>
                    <?php endif; ?>
                    
                    <p><strong><i class="fas fa-calendar"></i> Posted:</strong> <?php echo date('F j, Y', strtotime($skill['created_at'])); ?></p>
                    
                    <?php if(isLoggedIn() && $_SESSION['user_id'] != $skill['user_id']): ?>
                        <a href="book-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn bg-green text-white btn-lg">
                            Book This Skill
                        </a>
                    <?php elseif(!isLoggedIn()): ?>
                        <a href="login.php" class="btn bg-green text-white">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        
        <div class="col-md-4">
            <!-- Provider Info -->
            <div class="card">
                <div class="card-header bg-green text-white">
                    <h5 class="mb-0">About the Provider</h5>
                </div>
                <div class="card-body">
                    <h5><?php echo $skill['full_name']; ?></h5>
                    <p class="text-muted">@<?php echo $skill['username']; ?></p>
                    
                    <?php if($avg_rating > 0): ?>
                    <div class="mb-2">
                        <strong>Rating:</strong>
                        <div class="rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $avg_rating ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                            <span class="ms-2">(<?php echo count($reviews); ?> reviews)</span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($skill['user_bio']): ?>
                    <p><?php echo nl2br($skill['user_bio']); ?></p>
                    <?php endif; ?>
                    
                    <?php if($skill['user_location']): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $skill['user_location']; ?></p>
                    <?php endif; ?>
                    
                    <?php if(isLoggedIn() && $_SESSION['user_id'] != $skill['user_id']): ?>
                        <a href="book-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn bg-green text-white btn-block">
                             Book This Skill
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Other Skills by Provider -->
            <?php if (count($other_skills) > 0): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">More from <?php echo $skill['full_name']; ?></h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach($other_skills as $other): ?>
                    <a href="skill-detail.php?id=<?php echo $other['skill_id']; ?>" class="list-group-item list-group-item-action">
                        <?php echo $other['title']; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>