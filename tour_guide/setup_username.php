<?php
/**
 * Setup username for tour guide - Manual approach
 * This script manually adds username functionality
 */

require_once '../includes/db_connect.php';

try {
    echo "<h2>Setting up username for tour guide...</h2>";
    
    // First, let's check current table structure
    echo "<h3>Current users table structure:</h3>";
    $stmt = $pdo->query("DESCRIBE users");
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td><td>{$row['Default']}</td><td>{$row['Extra']}</td></tr>";
    }
    echo "</table>";
    
    // Check if username column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'username'");
    if ($stmt->rowCount() == 0) {
        echo "<p>Adding username column...</p>";
        $pdo->exec("ALTER TABLE users ADD COLUMN username VARCHAR(50) UNIQUE AFTER email");
        echo "<p style='color: green;'>✓ Username column added successfully</p>";
    } else {
        echo "<p style='color: blue;'>Username column already exists</p>";
    }
    
    // Update tour guide user with username
    echo "<h3>Updating tour guide user...</h3>";
    $stmt = $pdo->prepare("SELECT id, fullname, email, role FROM users WHERE email = 'tourguide@example.com'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>Found tour guide user: {$user['fullname']} ({$user['email']})</p>";
        
        // Update with username
        $updateStmt = $pdo->prepare("UPDATE users SET username = 'tourguide' WHERE id = ?");
        $updateStmt->execute([$user['id']]);
        echo "<p style='color: green;'>✓ Username 'tourguide' assigned successfully</p>";
    } else {
        echo "<p style='color: red;'>Tour guide user not found. Creating new one...</p>";
        
        // Create tour guide user with username
        $stmt = $pdo->prepare("INSERT INTO users (fullname, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            'Tour Guide Demo',
            'tourguide@example.com', 
            'tourguide',
            password_hash('tourguide123', PASSWORD_DEFAULT),
            'tour_guide'
        ]);
        echo "<p style='color: green;'>✓ Tour guide user created with username</p>";
    }
    
    echo "<h3>Updated Login Credentials:</h3>";
    echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 5px;'>";
    echo "<strong>Username:</strong> tourguide<br>";
    echo "<strong>Password:</strong> tourguide123<br>";
    echo "<strong>Role:</strong> tour_guide";
    echo "</div>";
    
    // Show all users with usernames
    echo "<h3>All users in database:</h3>";
    $stmt = $pdo->query("SELECT id, fullname, email, username, role FROM users ORDER BY id");
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Role</th></tr>";
    while ($user = $stmt->fetch()) {
        echo "<tr><td>{$user['id']}</td><td>{$user['fullname']}</td><td>{$user['email']}</td><td>{$user['username']}</td><td>{$user['role']}</td></tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Username Setup Complete</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <p><a href="login.php">← Back to Tour Guide Login</a></p>
</body>
</html>