<?php
require_once 'includes/db_connect.php';

echo "Tour Guide Login Credentials:\n";
echo "============================\n";

try {
    $stmt = $pdo->query("SELECT tg.*, u.username as user_username FROM tour_guides tg LEFT JOIN users u ON tg.user_id = u.id");
    $guides = $stmt->fetchAll();
    
    foreach($guides as $guide) {
        echo "Username: " . $guide['username'] . "\n";
        echo "Name: " . $guide['fullname'] . "\n";
        echo "User ID: " . $guide['user_id'] . "\n";
        echo "Guide ID: " . $guide['id'] . "\n";
        echo "Password: [Hashed - use existing user password]\n";
        echo "\n";
    }
    
    // Also check the original user password
    echo "Original User Account Details:\n";
    echo "============================\n";
    $user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $user_stmt->execute([$guides[0]['user_id']]);
    $user = $user_stmt->fetch();
    
    if ($user) {
        echo "User Username: " . $user['username'] . "\n";
        echo "User Email: " . $user['email'] . "\n";
        echo "User Role: " . $user['role'] . "\n";
        echo "Password: [Use the same password as the original user account]\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>