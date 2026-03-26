<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT s.*, u.full_name, u.location as user_location, c.category_name 
        FROM skills s 
        JOIN users u ON s.user_id = u.user_id 
        JOIN categories c ON s.category_id = c.category_id 
        WHERE s.status = 'approved'";

if ($category_filter) {
    $sql .= " AND s.category_id = " . intval($category_filter);
}

if ($search) {
    $sql .= " AND (s.title LIKE '%$search%' OR s.description LIKE '%$search%')";
}

$sql .= " ORDER BY s.created_at DESC";

$skills = $pdo->query($sql)->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<div class="container mt-5">
    <h2>Browse Skills</h2>
    
    <!-- Search and Filter -->
    <div class="search-filters mt-4">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Search skills..." value="<?php echo $search; ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-control" name="category">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $category): ?>
                        <option value="<?php echo $category['category_id']; ?>" <?php echo $category_filter == $category['category_id'] ? 'selected' : ''; ?>>
                            <?php echo $category['category_name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn bg-green text-white">Filter</button>
                    <a href="skills.php" class="btn btn-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Skills Grid -->
    <div class="row mt-4" id="skillsContainer">
        <?php if (count($skills) > 0): ?>
            <?php foreach($skills as $skill): ?>
            <div class="col-md-4 mb-4">
                <div class="card skill-card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $skill['title']; ?></h5>
                        <p class="card-text"><?php echo substr($skill['description'], 0, 150); ?>...</p>
                        <div class="mb-2">
                            <span class="badge bg-green"><?php echo $skill['category_name']; ?></span>
                            <span class="badge bg-info"><?php echo $skill['skill_level']; ?></span>
                        </div>
                        <p class="mb-1"><small class="text-muted">Offered by: <?php echo $skill['full_name']; ?></small></p>
                        <?php if($skill['location']): ?>
                        <p class="mb-1"><small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo $skill['location']; ?></small></p>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="skill-detail.php?id=<?php echo $skill['skill_id']; ?>" class="btn bg-green text-white">View Details</a>
                        <?php if(isLoggedIn() && $_SESSION['user_id'] != $skill['user_id']): ?>
                        <a href="book-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn bg-green text-white">Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center">No skills found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>