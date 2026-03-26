<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$skill_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get skill details
$sql = "SELECT s.*, u.user_id as provider_id, u.full_name, u.email 
        FROM skills s 
        JOIN users u ON s.user_id = u.user_id 
        WHERE s.skill_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$skill_id]);
$skill = $stmt->fetch();

if (!$skill) {
    header('Location: skills.php');
    exit();
}

// Check if user is trying to book their own skill
if ($skill['user_id'] == $_SESSION['user_id']) {
    header('Location: skill-detail.php?id=' . $skill_id);
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_date = $_POST['booking_date'];
    $time_slot = trim($_POST['time_slot']);
    $message = trim($_POST['message']);
    $requester_id = $_SESSION['user_id'];
    $provider_id = $skill['user_id'];
    
    if (empty($booking_date) || empty($time_slot)) {
        $error = 'Please fill in all required fields';
    } else {
        // Create booking
        $sql = "INSERT INTO bookings (skill_id, requester_id, provider_id, booking_date, time_slot, message) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$skill_id, $requester_id, $provider_id, $booking_date, $time_slot, $message])) {
            $booking_id = $pdo->lastInsertId();
            
            // Create notification for provider
            $notification_message = $_SESSION['full_name'] . ' has requested to book your skill: ' . $skill['title'];
            $sql = "INSERT INTO notifications (user_id, type, message) VALUES (?, 'booking', ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$provider_id, $notification_message]);
            
            $success = 'Booking request sent successfully! The provider will contact you soon.';
        } else {
            $error = 'Failed to create booking. Please try again.';
        }
    }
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
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-green text-white">
                    <h4 class="mb-0">Book Skill: <?php echo $skill['title']; ?></h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center">
                            <a href="user/dashboard.php" class="btn bg-green text-white">Go to Dashboard</a>
                            <a href="skills.php" class="btn btn-secondary">Browse More Skills</a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h5>Skill Details:</h5>
                            <p><strong>Provider:</strong> <?php echo $skill['full_name']; ?></p>
                            <p><strong>Skill Level:</strong> <?php echo $skill['skill_level']; ?></p>
                            <?php if($skill['location']): ?>
                            <p><strong>Location:</strong> <?php echo $skill['location']; ?></p>
                            <?php endif; ?>
                            <?php if($skill['availability']): ?>
                            <p><strong>Provider's Availability:</strong> <?php echo $skill['availability']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="booking_date" class="form-label">Preferred Date *</label>
                                <input type="date" class="form-control" id="booking_date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="time_slot" class="form-label">Preferred Time *</label>
                                <input type="text" class="form-control" id="time_slot" name="time_slot" placeholder="e.g., 2:00 PM - 4:00 PM" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Message to Provider</label>
                                <textarea class="form-control" id="message" name="message" rows="4" placeholder="Tell the provider what you'd like to learn or any specific requirements..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn bg-green text-white">Send Booking Request</button>
                            <a href="skill-detail.php?id=<?php echo $skill_id; ?>" class="btn btn-secondary">Cancel</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>