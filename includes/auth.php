<?php
require_once __DIR__ . '/../config/database.php';

// Registration Function
function registerUser($username, $email, $password, $full_name, $phone, $location, $bio) {
    global $pdo;
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $sql = "INSERT INTO users (username, email, password, full_name, phone, location, bio) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $location, $bio]);
    } catch(PDOException $e) {
        return false;
    }
}

// Login Function
function loginUser($username, $password) {
    global $pdo;
    
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'active') {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
    }
    return false;
}

// Logout Function
function logoutUser() {
    session_destroy();
    header('Location: /community-skills-exchange/index.php');
    exit();
}
?>