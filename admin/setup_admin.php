<?php
/**
 * Admin Setup Script
 * Creates a default admin user for the system
 */

require_once '../includes/db_connect.php';

// Default admin credentials
$admin_name = 'System Administrator';
$admin_username = 'admin@sanrafaelcave.com'; // Using email as username
$admin_password = 'admin123'; // Change this in production!

try {
    // First, ensure the admins table exists
    $create_table_sql = "CREATE TABLE IF NOT EXISTS `admins` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `fullname` varchar(100) NOT NULL,
        `username` varchar(50) NOT NULL,
        `password` varchar(255) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($create_table_sql);
    
    // Check if admin user already exists in admins table
    $check_stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $check_stmt->execute([$admin_username]);
    
    if ($check_stmt->fetch()) {
        echo "<div style='padding: 20px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px;'>";
        echo "<h3>⚠️ Admin User Already Exists</h3>";
        echo "<p>An admin user with username <strong>$admin_username</strong> already exists in the admins table.</p>";
        echo "<p>If you need to reset the password, please delete the existing admin user first.</p>";
        echo "</div>";
    } else {
        // Hash the password
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
        
        // Insert admin user into admins table
        $stmt = $pdo->prepare("INSERT INTO admins (fullname, username, password) VALUES (?, ?, ?)");
        $stmt->execute([$admin_name, $admin_username, $hashed_password]);
        
        echo "<div style='padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px;'>";
        echo "<h3>✅ Admin User Created Successfully!</h3>";
        echo "<p><strong>Name:</strong> $admin_name</p>";
        echo "<p><strong>Username:</strong> $admin_username</p>";
        echo "<p><strong>Password:</strong> $admin_password</p>";
        echo "<p><strong>Table:</strong> admins</p>";
        echo "<hr>";
        echo "<p><strong>⚠️ IMPORTANT SECURITY NOTE:</strong></p>";
        echo "<ul>";
        echo "<li>Please change the default password immediately after first login</li>";
        echo "<li>Delete this setup file after use for security</li>";
        echo "<li>Use a strong password in production environment</li>";
        echo "</ul>";
        echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>";
    echo "<h3>❌ Error Creating Admin User</h3>";
    echo "<p>Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - San Rafael Cave</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .info {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Admin User Setup</h1>
        
        <div class="info">
            <h3>ℹ️ About This Setup</h3>
            <p>This script creates a default administrator account for the San Rafael Cave booking system.</p>
            <p>The admin account will have full access to:</p>
            <ul>
                <li>User management</li>
                <li>Booking management</li>
                <li>System settings</li>
                <li>Reports and analytics</li>
            </ul>
        </div>
        
        <div class="warning">
            <h3>⚠️ Security Recommendations</h3>
            <ul>
                <li><strong>Change the default password</strong> immediately after first login</li>
                <li><strong>Delete this setup file</strong> after creating the admin user</li>
                <li><strong>Use strong passwords</strong> in production environment</li>
                <li><strong>Enable two-factor authentication</strong> if available</li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <p><a href="../index.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">← Back to Home</a></p>
        </div>
    </div>
</body>
</html>