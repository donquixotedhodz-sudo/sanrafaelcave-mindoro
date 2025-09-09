<?php
/**
 * Tour Guide Dashboard
 * Main interface for tour guides to manage their tours and bookings
 */

// Include role-based authentication
require_once '../includes/role_auth_check.php';

// Require tour guide role to access this page
requireRole('tour_guide');

// Include database connection
require_once '../includes/db_connect.php';

// Get tour guide information from session
$tour_guide_id = $_SESSION['tour_guide_id'] ?? null;
$tour_guide_name = $_SESSION['tour_guide_name'] ?? 'Tour Guide';
$user_id = $_SESSION['user_id'];

// Get tour guide statistics
try {
    // Total bookings for this tour guide
    $total_stmt = $pdo->prepare("SELECT COUNT(*) as total_bookings FROM bookings WHERE tour_guide_id = ?");
    $total_stmt->execute([$tour_guide_id]);
    $total_bookings = $total_stmt->fetch()['total_bookings'];
    
    // Confirmed bookings
    $confirmed_stmt = $pdo->prepare("SELECT COUNT(*) as confirmed_bookings FROM bookings WHERE tour_guide_id = ? AND booking_status = 'confirmed'");
    $confirmed_stmt->execute([$tour_guide_id]);
    $confirmed_bookings = $confirmed_stmt->fetch()['confirmed_bookings'];
    
    // Pending bookings
    $pending_stmt = $pdo->prepare("SELECT COUNT(*) as pending_bookings FROM bookings WHERE tour_guide_id = ? AND booking_status = 'pending'");
    $pending_stmt->execute([$tour_guide_id]);
    $pending_bookings = $pending_stmt->fetch()['pending_bookings'];
    
    // Upcoming tours (next 7 days)
    $upcoming_stmt = $pdo->prepare("
        SELECT b.*, ce.name as expedition_name 
        FROM bookings b 
        LEFT JOIN cave_explorations ce ON b.expedition_id = ce.id 
        WHERE b.tour_guide_id = ? AND b.tour_date >= CURDATE() AND b.tour_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY b.tour_date ASC, b.tour_time ASC 
        LIMIT 5
    ");
    $upcoming_stmt->execute([$tour_guide_id]);
    $upcoming_tours = $upcoming_stmt->fetchAll();
    
} catch (PDOException $e) {
    $total_bookings = 0;
    $confirmed_bookings = 0;
    $pending_bookings = 0;
    $upcoming_tours = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Guide Dashboard - San Rafael Cave</title>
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
            background: linear-gradient(90deg, #28a745, #20c997);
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
            border-left: 4px solid #28a745;
            margin-bottom: 1.5rem;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        .stat-card.total {
            border-left-color: #007bff;
        }
        .stat-card.confirmed {
            border-left-color: #28a745;
        }
        .stat-card.pending {
            border-left-color: #ffc107;
        }
        .stat-icon {
            font-size: 2.5rem;
        }
        .stat-icon.total {
            color: #007bff;
        }
        .stat-icon.confirmed {
            color: #28a745;
        }
        .stat-icon.pending {
            color: #ffc107;
        }
        .tour-card {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .tour-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
        }
        .tour-guide-actions {
            background: linear-gradient(45deg, #28a745, #20c997);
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
            background: linear-gradient(90deg, #28a745, #20c997);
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
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home me-2"></i>
                            <span>Back to Home</span>
                        </a>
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
                    <i class="fas fa-route me-2" style="color: #28a745;"></i>
                    Tour Guide Dashboard
                </h2>

            <!-- Quick Actions -->
            <div class="tour-guide-actions mb-4">
                <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-calendar-plus me-1"></i> Add Tour
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-users me-1"></i> View Bookings
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-clock me-1"></i> Schedule
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-light btn-sm w-100" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-chart-line me-1"></i> Reports
                        </button>
                    </div>
                </div>
            </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card total">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon total me-3">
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
                        <div class="stat-card confirmed">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon confirmed me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0"><?php echo number_format($confirmed_bookings); ?></h3>
                                    <p class="text-muted mb-0">Confirmed Tours</p>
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

                <!-- Upcoming Tours -->
                <div class="row">
                    <div class="col-12">
                        <h4 class="mb-3">
                            <i class="fas fa-calendar-alt me-2" style="color: #28a745;"></i>
                            Upcoming Tours (Next 7 Days)
                        </h4>
                    <?php if (empty($upcoming_tours)): ?>
                        <div class="tour-card text-center">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No upcoming tours</h5>
                            <p class="text-muted">Your upcoming tours will appear here once bookings are confirmed.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming_tours as $tour): ?>
                            <div class="tour-card">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($tour['person1_name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($tour['contact_email']); ?></small>
                                    </div>
                                    <div class="col-md-3">
                                        <strong><?php echo htmlspecialchars($tour['expedition_name'] ?? 'Cave Exploration'); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo date('M j, Y', strtotime($tour['tour_date'])); ?> at <?php echo date('g:i A', strtotime($tour['tour_time'])); ?></small>
                                    </div>
                                    <div class="col-md-2">
                                        <strong><?php echo $tour['num_participants']; ?> pax</strong>
                                        <br>
                                        <small class="text-muted">₱<?php echo number_format($tour['total_amount'], 2); ?></small>
                                    </div>
                                    <div class="col-md-2">
                                        <?php
                                        $status_class = '';
                                        switch ($tour['booking_status']) {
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
                                            <?php echo ucfirst($tour['booking_status']); ?>
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted">
                                            Ref: <?php echo htmlspecialchars($tour['booking_reference']); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tour Guide Info -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Tour Guide Information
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
                                            <strong>Guide ID:</strong> <?php echo $tour_guide_id; ?><br>
                                            <strong>Role:</strong> Tour Guide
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