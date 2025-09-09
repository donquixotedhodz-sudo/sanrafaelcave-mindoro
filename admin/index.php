<?php
/**
 * Admin Section Index
 * Provides navigation and setup options for the admin section
 */

session_start();
require_once '../includes/db_connect.php';

// Check if admin user exists in admins table
$admin_exists = false;
try {
    // First check if admins table exists
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'admins'");
    $stmt->execute();
    $admins_table_exists = $stmt->rowCount() > 0;
    
    if ($admins_table_exists) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM admins");
        $stmt->execute();
        $result = $stmt->fetch();
        $admin_exists = $result['count'] > 0;
    }
} catch (PDOException $e) {
    // Database error, assume no admin exists
    $admin_exists = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Section - San Rafael Cave</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }
        
        .admin-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        
        .admin-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            backdrop-filter: blur(10px);
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }
        
        .admin-header i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .admin-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .admin-body {
            padding: 2rem;
        }
        
        .option-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .option-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
            color: inherit;
            text-decoration: none;
        }
        
        .option-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
        }
        
        .back-link {
            position: absolute;
            top: 1rem;
            left: 1rem;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: rgba(255, 255, 255, 0.8);
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
            </a>
            
            <div class="admin-header">
                <i class="fas fa-user-shield"></i>
                <h1>Admin Section</h1>
                <p class="mb-0">San Rafael Cave Management System</p>
            </div>
            
            <div class="admin-body">
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-4 text-center">Choose an option to continue</h5>
                    </div>
                </div>
                
                <div class="row">
                    <?php if (!$admin_exists): ?>
                        <div class="col-12">
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Setup Required:</strong> No admin user found. Please create an admin account first.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <a href="setup_admin.php" class="option-card">
                                <div class="text-center">
                                    <div class="option-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <h5>Setup Admin</h5>
                                    <p class="text-muted mb-0">Create the first admin account</p>
                                    <span class="badge bg-warning status-badge mt-2">Required</span>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="option-card" style="opacity: 0.5; cursor: not-allowed;">
                                <div class="text-center">
                                    <div class="option-icon">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </div>
                                    <h5>Admin Login</h5>
                                    <p class="text-muted mb-0">Access admin dashboard</p>
                                    <span class="badge bg-secondary status-badge mt-2">Disabled</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>System Ready:</strong> Admin account exists. You can now log in to the admin panel.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <a href="login.php" class="option-card">
                                <div class="text-center">
                                    <div class="option-icon">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </div>
                                    <h5>Admin Login</h5>
                                    <p class="text-muted mb-0">Access admin dashboard</p>
                                    <span class="badge bg-success status-badge mt-2">Available</span>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-6">
                            <a href="setup_admin.php" class="option-card">
                                <div class="text-center">
                                    <div class="option-icon">
                                        <i class="fas fa-user-cog"></i>
                                    </div>
                                    <h5>Manage Admin</h5>
                                    <p class="text-muted mb-0">Create additional admin accounts</p>
                                    <span class="badge bg-info status-badge mt-2">Optional</span>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>
                                    System Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>Admin Users:</strong> <?php echo $admin_exists ? 'Configured' : 'Not configured'; ?><br>
                                            <strong>Database:</strong> Connected
                                        </small>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>System Time:</strong> <?php echo date('F j, Y g:i A'); ?><br>
                                            <strong>Status:</strong> <?php echo $admin_exists ? 'Ready' : 'Setup Required'; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>