<?php
session_start();
require_once '../includes/db_connect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: login.php');
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate input
if (empty($email) || empty($password)) {
    $_SESSION['error_message'] = 'Please fill in all fields.';
    header('Location: login.php');
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = 'Please enter a valid email address.';
    header('Location: login.php');
    exit();
}

try {
    // Check if admin exists in admins table using email as username
    $stmt = $pdo->prepare("SELECT id, fullname, username, password FROM admins WHERE username = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        $_SESSION['error_message'] = 'Invalid credentials or you are not authorized as an administrator.';
        header('Location: login.php');
        exit();
    }
    
    // Verify password
    if (!password_verify($password, $admin['password'])) {
        $_SESSION['error_message'] = 'Invalid password.';
        header('Location: login.php');
        exit();
    }
    
    // Login successful - set session variables
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['user_fullname'] = $admin['fullname'];
    $_SESSION['user_email'] = $admin['username']; // Using username as email for compatibility
    $_SESSION['user_role'] = 'admin'; // Set role as admin
    
    // Set success message
    $_SESSION['success_message'] = 'Welcome back, ' . htmlspecialchars($admin['fullname']) . '!';
    
    // Redirect to admin dashboard
    header('Location: dashboard.php');
    exit();
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Database error occurred. Please try again.';
    // Log the error for debugging (in production, use proper logging)
    error_log('Admin login error: ' . $e->getMessage());
    header('Location: login.php');
    exit();
}
?>