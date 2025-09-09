<?php
require_once '../includes/db_connect.php';
require_once '../includes/booking_helper.php';
require_once '../includes/role_auth_check.php';

// Require admin role to access this page
requireRole('admin');

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_fullname'];

// Handle booking status updates and tour guide assignments
if ($_POST && isset($_POST['action']) && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action'];
    
    try {
        if ($action === 'confirm') {
            $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'confirmed' WHERE id = ?");
            $stmt->execute([$booking_id]);
            $_SESSION['success_message'] = 'Booking confirmed successfully!';
        } elseif ($action === 'cancel') {
            $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'cancelled' WHERE id = ?");
            $stmt->execute([$booking_id]);
            $_SESSION['success_message'] = 'Booking cancelled successfully!';
        } elseif ($action === 'pending') {
            $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'pending' WHERE id = ?");
            $stmt->execute([$booking_id]);
            $_SESSION['success_message'] = 'Booking status updated to pending!';
        } elseif ($action === 'assign_guide') {
            $tour_guide_id = isset($_POST['tour_guide_id']) && $_POST['tour_guide_id'] !== '' ? (int)$_POST['tour_guide_id'] : null;
            $stmt = $pdo->prepare("UPDATE bookings SET tour_guide_id = ? WHERE id = ?");
            $stmt->execute([$tour_guide_id, $booking_id]);
            $_SESSION['success_message'] = $tour_guide_id ? 'Tour guide assigned successfully!' : 'Tour guide removed successfully!';
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Error updating booking: ' . $e->getMessage();
    }
    
    header('Location: manage_bookings.php');
    exit();
}

// Check for success/error messages
$success_message = '';
$error_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// Fetch available tour guides from tour_guides table
try {
    $guides_stmt = $pdo->prepare("SELECT id, fullname FROM tour_guides ORDER BY fullname");
    $guides_stmt->execute();
    $tour_guides = $guides_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $tour_guides = [];
}

// Fetch all bookings using the normalized view for better performance
try {
    $stmt = $pdo->prepare("SELECT * FROM v_booking_details ORDER BY created_at DESC");
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error fetching bookings: " . $e->getMessage();
    $bookings = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - San Rafael Cave Admin</title>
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
        
        .table-container {
            margin-top: 20px;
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
        
        .action-buttons .btn {
            margin: 2px;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .booking-details {
            font-size: 0.85rem;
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
                    <i class="fas fa-calendar-alt me-2" style="color: #667eea;"></i>
                    Manage Bookings
                </h2>
                
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($success_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($bookings)): ?>
                    <div class="alert alert-info">
                        <h5>No bookings found</h5>
                        <p>No customer bookings have been made yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-container" style="position: relative; max-height: 70vh; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem;">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark" style="position: sticky; top: 0; z-index: 10;">
                                <tr>
                                    <th class="text-center">Booking ID</th>
                                    <th class="text-center">Customer</th>
                                    <th class="text-center">Expedition</th>
                                    <th class="text-center">Tour Date</th>
                                    <th class="text-center">Participants</th>
                                    <th class="text-center">Total Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Tour Guide</th>
                                    <th class="text-center">Payment</th>
                                    <th class="text-center">Created</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td class="text-center"><?php echo htmlspecialchars(formatBookingReference($booking['booking_reference'], $booking['id'])); ?></td>
                                        <td class="text-center booking-details">
                                            <strong><?php echo htmlspecialchars($booking['customer_name'] ?? 'Unknown'); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($booking['customer_email'] ?? $booking['contact_email']); ?></small>
                                        </td>
                                        <td class="text-center"><?php echo htmlspecialchars($booking['expedition_title'] ?? 'Unknown Expedition'); ?></td>
                                        <td class="text-center"><?php echo date('M d, Y', strtotime($booking['tour_date'])); ?></td>
                                        <td class="text-center">
                                            <?php 
                                            $participant_count = 0;
                                            if (!empty($booking['person1_name'])) $participant_count++;
                                            if (!empty($booking['person2_name'])) $participant_count++;
                                            if (!empty($booking['person3_name'])) $participant_count++;
                                            ?>
                                            <span class="badge bg-info text-dark fs-6"><?php echo $participant_count; ?> person<?php echo $participant_count > 1 ? 's' : ''; ?></span>
                                            <br>
                                            <small class="text-muted">
                                                <?php if (!empty($booking['person1_name'])): ?>
                                                    <?php echo htmlspecialchars($booking['person1_name']); ?><br>
                                                <?php endif; ?>
                                                <?php if (!empty($booking['person2_name'])): ?>
                                                    <?php echo htmlspecialchars($booking['person2_name']); ?><br>
                                                <?php endif; ?>
                                                <?php if (!empty($booking['person3_name'])): ?>
                                                    <?php echo htmlspecialchars($booking['person3_name']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td class="text-center">$<?php echo number_format($booking['total_amount'], 2); ?></td>
                                        <td class="text-center">
                                            <?php 
                                            $status = $booking['booking_status'];
                                            $badgeClass = '';
                                            switch($status) {
                                                case 'confirmed':
                                                    $badgeClass = 'bg-success';
                                                    break;
                                                case 'pending':
                                                    $badgeClass = 'bg-warning text-dark';
                                                    break;
                                                case 'cancelled':
                                                    $badgeClass = 'bg-danger';
                                                    break;
                                                default:
                                                    $badgeClass = 'bg-secondary';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                                        </td>
                                        <td class="text-center">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                <input type="hidden" name="action" value="assign_guide">
                                                <select name="tour_guide_id" class="form-select form-select-sm" 
                                                        onchange="this.form.submit()" style="min-width: 150px;">
                                                    <option value="">Select Guide</option>
                                                    <?php foreach ($tour_guides as $guide): ?>
                                                        <option value="<?php echo $guide['id']; ?>"
                                                                <?php echo ($booking['tour_guide_id'] == $guide['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($guide['fullname']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>
                                            <?php if (!empty($booking['tour_guide_name'])): ?>
                                                <small class="text-muted d-block mt-1">
                                                    <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($booking['tour_guide_name']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($booking['payment_proof'])): ?>
                                                <a href="../uploads/payment_proofs/<?php echo htmlspecialchars($booking['payment_proof']); ?>" 
                                                   class="btn btn-outline-primary btn-sm" target="_blank">
                                                   <i class="fas fa-eye"></i> View
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">No proof</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <small class="text-muted">
                                                <?php echo date('M j, Y', strtotime($booking['created_at'])); ?><br>
                                                <?php echo date('g:i A', strtotime($booking['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <?php if ($booking['booking_status'] !== 'confirmed'): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                        <input type="hidden" name="action" value="confirm">
                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                                onclick="return confirm('Confirm this booking?')">
                                                            <i class="fas fa-check"></i> Confirm
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($booking['booking_status'] !== 'pending'): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                        <input type="hidden" name="action" value="pending">
                                                        <button type="submit" class="btn btn-warning btn-sm" 
                                                                onclick="return confirm('Set booking to pending?')">
                                                            <i class="fas fa-clock"></i> Pending
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($booking['booking_status'] !== 'cancelled'): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                        <input type="hidden" name="action" value="cancel">
                                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                                onclick="return confirm('Cancel this booking? This action cannot be undone.')">
                                                            <i class="fas fa-times"></i> Cancel
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($booking['special_requests'])): ?>
                                                    <button class="btn btn-outline-info btn-sm" 
                                                            data-bs-toggle="tooltip" 
                                                            title="<?php echo htmlspecialchars($booking['special_requests']); ?>">
                                                        <i class="fas fa-sticky-note"></i> Notes
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <p class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Total Bookings: <strong><?php echo count($bookings); ?></strong> | 
                            Confirmed: <strong><?php echo count(array_filter($bookings, function($b) { return $b['booking_status'] === 'confirmed'; })); ?></strong> | 
                            Pending: <strong><?php echo count(array_filter($bookings, function($b) { return $b['booking_status'] === 'pending'; })); ?></strong> | 
                            Cancelled: <strong><?php echo count(array_filter($bookings, function($b) { return $b['booking_status'] === 'cancelled'; })); ?></strong>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        </div>
    </div>

    <style>
        .table-container {
            overflow-x: auto;
        }
        
        .table-container table {
            table-layout: auto;
            min-width: 100%;
        }
        
        .table-container .table td,
        .table-container .table th {
            white-space: normal;
            word-wrap: break-word;
            padding: 0.75rem 0.5rem;
            vertical-align: top;
        }
        
        /* Minimum widths for better readability */
        .table-container th:nth-child(1),
        .table-container td:nth-child(1) { min-width: 120px; }
        .table-container th:nth-child(2),
        .table-container td:nth-child(2) { min-width: 150px; }
        .table-container th:nth-child(3),
        .table-container td:nth-child(3) { min-width: 150px; }
        .table-container th:nth-child(4),
        .table-container td:nth-child(4) { min-width: 100px; }
        .table-container th:nth-child(5),
        .table-container td:nth-child(5) { min-width: 180px; }
        .table-container th:nth-child(6),
        .table-container td:nth-child(6) { min-width: 100px; }
        .table-container th:nth-child(7),
        .table-container td:nth-child(7) { min-width: 80px; }
        .table-container th:nth-child(8),
        .table-container td:nth-child(8) { min-width: 160px; }
        .table-container th:nth-child(9),
        .table-container td:nth-child(9) { min-width: 100px; }
        .table-container th:nth-child(10),
        .table-container td:nth-child(10) { min-width: 100px; }
        .table-container th:nth-child(11),
        .table-container td:nth-child(11) { min-width: 200px; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-container {
                font-size: 0.875rem;
            }
            
            .table-container .table td,
            .table-container .table th {
                padding: 0.5rem 0.25rem;
            }
            
            .action-buttons .btn {
                font-size: 0.7rem;
                padding: 0.2rem 0.4rem;
                margin: 1px;
            }
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>