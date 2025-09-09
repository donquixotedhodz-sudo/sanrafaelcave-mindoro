<?php
session_start();
require_once '../includes/db_connect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: login.php');
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate input
if (empty($username) || empty($password)) {
    $_SESSION['error_message'] = 'Please fill in all fields.';
    header('Location: login.php');
    exit();
}

try {
    // Check if username exists in tour_guides table and get tour guide data
    $stmt = $pdo->prepare("
        SELECT tg.id as tour_guide_id, tg.user_id, tg.username, tg.fullname as tour_guide_name, 
               tg.password, u.email
        FROM tour_guides tg 
        JOIN users u ON tg.user_id = u.id 
        WHERE tg.username = ?
    ");
    $stmt->execute([$username]);
    $tour_guide = $stmt->fetch();
    
    if (!$tour_guide) {
        $_SESSION['error_message'] = 'Invalid username or you are not authorized as a tour guide.';
        header('Location: login.php');
        exit();
    }
    
    // Verify password
    if (!password_verify($password, $tour_guide['password'])) {
        $_SESSION['error_message'] = 'Invalid password.';
        header('Location: login.php');
        exit();
    }
    
    // Login successful - set session variables
    $_SESSION['user_logged_in'] = true; // Required by role_auth_check.php
    $_SESSION['user_id'] = $tour_guide['user_id'];
    $_SESSION['user_fullname'] = $tour_guide['tour_guide_name'];
    $_SESSION['user_email'] = $tour_guide['email'];
    $_SESSION['user_role'] = 'tour_guide';
    $_SESSION['username'] = $tour_guide['username'];
    $_SESSION['tour_guide_id'] = $tour_guide['tour_guide_id'];
    $_SESSION['tour_guide_name'] = $tour_guide['tour_guide_name'];
    
    // Redirect to tour guide dashboard
    header('Location: dashboard.php');
    exit();
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Database error occurred. Please try again.';
    header('Location: login.php');
    exit();
}
?>