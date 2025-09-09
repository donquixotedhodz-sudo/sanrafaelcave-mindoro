<?php
/**
 * Database Setup Script
 * Executes the SQL file to create database and tables
 */

try {
    // Connect to MySQL server (without selecting database)
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Setting up Database</h2>";
    
    // Read the SQL file
    $sql_file = __DIR__ . '/san-rafael-cave_db.sql';
    $sql_content = file_get_contents($sql_file);
    
    if ($sql_content === false) {
        throw new Exception('Could not read SQL file');
    }
    
    // Split SQL statements by semicolon
    $statements = array_filter(array_map('trim', explode(';', $sql_content)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^\s*--/', $statement)) {
            try {
                $pdo->exec($statement);
                echo "<p>✅ Executed: " . substr($statement, 0, 50) . "...</p>";
            } catch (PDOException $e) {
                // Some errors are expected (like table already exists)
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "<p>⚠️ Warning: " . $e->getMessage() . "</p>";
                }
            }
        }
    }
    
    // Create a test customer account
    $pdo->exec("USE san_rafael_cave_db");
    
    // Check if test user already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['customer@test.com']);
    
    if ($stmt->fetchColumn() == 0) {
        $test_email = 'customer@test.com';
        $test_password = password_hash('test123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Test Customer', $test_email, $test_password, 'customer']);
        
        echo "<p>✅ Test customer account created:</p>";
        echo "<p><strong>Email:</strong> customer@test.com</p>";
        echo "<p><strong>Password:</strong> test123</p>";
    } else {
        echo "<p>ℹ️ Test customer account already exists</p>";
    }
    
    echo "<h3>✅ Database setup completed successfully!</h3>";
    echo "<p><a href='../index.php'>Go to Homepage</a></p>";
    
} catch (Exception $e) {
    echo "<h2>❌ Setup Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>