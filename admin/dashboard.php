<?php
/**
 * Admin Dashboard
 * Main interface for administrators to manage the system
 */

// Include role-based authentication
require_once '../includes/role_auth_check.php';

// Require admin role to access this page
requireRole('admin');

// Include database connection
require_once '../includes/db_connect.php';

// Get admin information
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_fullname'];

// Get system statistics
try {
    // Total users
    $users_stmt = $pdo->prepare("SELECT COUNT(*) as total_users FROM users");
    $users_stmt->execute();
    $total_users = $users_stmt->fetch()['total_users'];
    
    // Total bookings
    $bookings_stmt = $pdo->prepare("SELECT COUNT(*) as total_bookings FROM bookings");
    $bookings_stmt->execute();
    $total_bookings = $bookings_stmt->fetch()['total_bookings'];
    
    // Pending bookings
    $pending_stmt = $pdo->prepare("SELECT COUNT(*) as pending_bookings FROM bookings WHERE booking_status = 'pending'");
    $pending_stmt->execute();
    $pending_bookings = $pending_stmt->fetch()['pending_bookings'];
    
    // Recent bookings
    $recent_stmt = $pdo->prepare("SELECT b.*, ce.name as expedition_name FROM bookings b LEFT JOIN cave_explorations ce ON b.expedition_id = ce.id ORDER BY b.created_at DESC LIMIT 5");
    $recent_stmt->execute();
    $recent_bookings = $recent_stmt->fetchAll();
    
} catch (PDOException $e) {
    $total_users = 0;
    $total_bookings = 0;
    $pending_bookings = 0;
    $recent_bookings = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - San Rafael Cave</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Navbar styles from main site */
        .navbar {
            background-color: rgba(0, 0, 0, 0.9);
            transition: all 0.3s ease;
            padding: 0.7rem 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            color: #fff;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 0.5rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3498db, #6c5ce7);
            bottom: -3px;
            left: 0;
            transition: width 0.3s ease;
        }

        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 76px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
            margin-bottom: 1.5rem;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        .stat-card.users {
            border-left-color: #28a745;
        }
        .stat-card.bookings {
            border-left-color: #007bff;
        }
        .stat-card.pending {
            border-left-color: #ffc107;
        }
        .stat-icon {
            font-size: 2.5rem;
        }
        .stat-icon.users {
            color: #28a745;
        }
        .stat-icon.bookings {
            color: #007bff;
        }
        .stat-icon.pending {
            color: #ffc107;
        }
        .booking-card {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .booking-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
        }
        .admin-actions {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        /* Custom hover effect for Back to Home button */
        .navbar .nav-link {
            position: relative;
            text-decoration: none;
        }
        
        .navbar .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3498db, #6c5ce7);
            bottom: -3px;
            left: 0;
            transition: width 0.3s ease;
        }
        
        .navbar .nav-link:hover:after {
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="../index.php">San Rafael Cave</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="container-fluid p-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="fas fa-user-shield me-2" style="color: #667eea;"></i>
                    Admin Dashboard
                </h2>

            <!-- Quick Actions -->
            <div class="admin-actions mb-4">
                <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-users me-1"></i> Manage Users
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-calendar me-1"></i> View Bookings
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-chart-bar me-1"></i> Reports
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-cog me-1"></i> Settings
                        </button>
                    </div>
                </div>
            </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card users">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon users me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0"><?php echo number_format($total_users); ?></h3>
                                    <p class="text-muted mb-0">Total Users</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card bookings">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bookings me-3">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0"><?php echo number_format($total_bookings); ?></h3>
                                    <p class="text-muted mb-0">Total Bookings</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card pending">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon pending me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0"><?php echo number_format($pending_bookings); ?></h3>
                                    <p class="text-muted mb-0">Pending Bookings</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="row">
                    <div class="col-12">
                        <h4 class="mb-3">
                            <i class="fas fa-history me-2" style="color: #667eea;"></i>
                            Recent Bookings
                        </h4>
                    <?php if (empty($recent_bookings)): ?>
                        <div class="booking-card text-center">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No bookings found</h5>
                            <p class="text-muted">Bookings will appear here once customers start making reservations.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_bookings as $booking): ?>
                            <div class="booking-card">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($booking['person1_name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($booking['contact_email']); ?></small>
                                    </div>
                                    <div class="col-md-3">
                                        <strong><?php echo htmlspecialchars($booking['expedition_name'] ?? 'Unknown Expedition'); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo date('M j, Y', strtotime($booking['tour_date'])); ?></small>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>₱<?php echo number_format($booking['total_amount'], 2); ?></strong>
                                    </div>
                                    <div class="col-md-2">
                                        <?php
                                        $status_class = '';
                                        switch ($booking['booking_status']) {
                                            case 'confirmed':
                                                $status_class = 'bg-success';
                                                break;
                                            case 'pending':
                                                $status_class = 'bg-warning text-dark';
                                                break;
                                            case 'cancelled':
                                                $status_class = 'bg-danger';
                                                break;
                                        }
                                        ?>
                                        <span class="badge status-badge <?php echo $status_class; ?>">
                                            <?php echo ucfirst($booking['booking_status']); ?>
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted">
                                            <?php echo date('M j, Y', strtotime($booking['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- System Info -->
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
                                            <strong>Last Login:</strong> <?php echo date('F j, Y g:i A'); ?><br>
                                            <strong>Server Time:</strong> <?php echo date('F j, Y g:i A'); ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>Admin ID:</strong> <?php echo $user_id; ?><br>
                                            <strong>Role:</strong> Administrator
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-refresh statistics every 30 seconds
        setInterval(function() {
            // You can implement AJAX refresh here if needed
            console.log('Statistics refresh interval');
        }, 30000);
        
        // Welcome message
        <?php if (isset($_SESSION['success_message'])): ?>
            alert('<?php echo addslashes($_SESSION['success_message']); unset($_SESSION['success_message']); ?>');
        <?php endif; ?>
    </script>
</body>
</html>