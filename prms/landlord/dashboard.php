<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    header("Location: ../index.php");
    exit();
}

// Handle payment confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    $payment_id = (int)$_POST['payment_id'];
    $landlord_id = $_SESSION['user_id']; // Added missing semicolon

    // Verify payment belongs to landlord's tenant
    $verify_query = "SELECT p.payment_id 
                    FROM payments p
                    JOIN tenants t ON p.tenant_id = t.tenant_id
                    JOIN units u ON t.unit_id = u.unit_id
                    JOIN properties prop ON u.property_id = prop.property_id
                    WHERE p.payment_id = ? AND prop.landlord_id = ?";
    
    $stmt = mysqli_prepare($conn, $verify_query);
    mysqli_stmt_bind_param($stmt, "ii", $payment_id, $landlord_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $update_query = "UPDATE payments SET payment_status = 'confirmed' WHERE payment_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $payment_id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Send notification to tenant
            $tenant_query = "SELECT t.user_id, p.amount 
                           FROM payments p
                           JOIN tenants t ON p.tenant_id = t.tenant_id
                           WHERE p.payment_id = ?";
            $stmt = mysqli_prepare($conn, $tenant_query);
            mysqli_stmt_bind_param($stmt, "i", $payment_id);
            mysqli_stmt_execute($stmt);
            $tenant_result = mysqli_stmt_get_result($stmt);
            $tenant = mysqli_fetch_assoc($tenant_result);
            
            if ($tenant) {
                $notification_message = "Your payment of ₱" . number_format($tenant['amount'], 2) . " has been confirmed";
                sendNotification($tenant['user_id'], $notification_message);
            }
            
            $success_message = "Payment confirmed successfully!";
        } else {
            $error_message = "Error confirming payment";
        }
    } else {
        $error_message = "Unauthorized action";
    }
}

// Handle notification deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_notification'])) {
    $notification_id = (int)$_POST['notification_id'];

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Delete notification record
        $query = "DELETE FROM notifications WHERE notification_id = '$notification_id'";
        mysqli_query($conn, $query);

        mysqli_commit($conn);
        $success_message = "Notification deleted successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error_message = "Error deleting notification: " . $e->getMessage();
    }
}

// Get dashboard statistics
$landlord_id = $_SESSION['user_id']; // Added missing semicolon

// Get total properties
$query = "SELECT COUNT(*) as total_properties FROM properties WHERE landlord_id = '$landlord_id'";
$result = mysqli_query($conn, $query);
$total_properties = mysqli_fetch_assoc($result)['total_properties'];

// Get total tenants
$query = "SELECT COUNT(DISTINCT t.tenant_id) as total_tenants 
          FROM tenants t 
          JOIN units u ON t.unit_id = u.unit_id 
          JOIN properties p ON u.property_id = p.property_id 
          WHERE p.landlord_id = '$landlord_id'";
$result = mysqli_query($conn, $query);
$total_tenants = mysqli_fetch_assoc($result)['total_tenants'];

// Get pending maintenance requests
$query = "SELECT COUNT(*) as pending_requests 
          FROM maintenance_requests mr 
          JOIN tenants t ON mr.tenant_id = t.tenant_id 
          JOIN units u ON t.unit_id = u.unit_id 
          JOIN properties p ON u.property_id = p.property_id 
          WHERE p.landlord_id = '$landlord_id' AND mr.status = 'pending'";
$result = mysqli_query($conn, $query);
$pending_requests = mysqli_fetch_assoc($result)['pending_requests'];

// Get pending payments
$query = "SELECT p.*, t.user_id as tenant_user_id, u.unit_number, prop.property_name,
          usr.username as tenant_name
          FROM payments p
          JOIN tenants t ON p.tenant_id = t.tenant_id
          JOIN units u ON t.unit_id = u.unit_id
          JOIN properties prop ON u.property_id = prop.property_id
          JOIN users usr ON t.user_id = usr.user_id
          WHERE prop.landlord_id = '$landlord_id' AND p.payment_status = 'pending'
          ORDER BY p.payment_date DESC";
$pending_payments = mysqli_query($conn, $query);

// Get recent notifications
$query = "SELECT * FROM notifications WHERE user_id = '$landlord_id' ORDER BY created_at DESC LIMIT 5";
$notifications = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord Dashboard - Tenantrix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
        }
        .nav-link {
            color: #ffffff;
        }
        .nav-link:hover {
            background: #34495e;
            color: #ffffff;
        }
        .nav-link.active {
            background: #34495e;
        }
        .stats-card {
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="d-flex flex-column p-3">
                    <h4 class="text-white mb-4">Tenantrix</h4>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link active">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="manage-properties.php" class="nav-link">
                                <i class="bi bi-building me-2"></i> Properties
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="manage-tenants.php" class="nav-link">
                                <i class="bi bi-people me-2"></i> Tenants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="reports.php" class="nav-link">
                                <i class="bi bi-file-text me-2"></i> Reports
                            </a>
                        </li>
                    </ul>
                    <hr class="text-white">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <h2 class="mb-4">Dashboard Overview</h2>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stats-card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Properties</h5>
                                <h2 class="card-text"><?php echo $total_properties; ?></h2>
                                <p class="mb-0"><i class="bi bi-building"></i> Properties under management</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Tenants</h5>
                                <h2 class="card-text"><?php echo $total_tenants; ?></h2>
                                <p class="mb-0"><i class="bi bi-people"></i> Active tenants</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Pending Requests</h5>
                                <h2 class="card-text"><?php echo $pending_requests; ?></h2>
                                <p class="mb-0"><i class="bi bi-tools"></i> Maintenance requests</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Payments -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pending Payments</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($pending_payments) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Tenant</th>
                                            <th>Property</th>
                                            <th>Unit</th>
                                            <th>Amount</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($payment = mysqli_fetch_assoc($pending_payments)): ?>
                                            <tr>
                                                <td><?php echo date('M j, Y', strtotime($payment['payment_date'])); ?></td>
                                                <td><?php echo htmlspecialchars($payment['tenant_name']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['property_name']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['unit_number']); ?></td>
                                                <td>₱<?php echo number_format($payment['amount'], 2); ?></td>
                                                <td><?php echo ucfirst($payment['payment_type']); ?></td>
                                                <td>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="payment_id" value="<?php echo $payment['payment_id']; ?>">
                                                        <button type="submit" name="confirm_payment" class="btn btn-sm btn-success">
                                                            <i class="bi bi-check-circle"></i> Confirm
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No pending payments</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Notifications -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Notifications</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($notifications) > 0): ?>
                            <ul class="list-group list-group-flush">
                                <?php while ($notification = mysqli_fetch_assoc($notifications)): ?>
                                    <li class="list-group-item">
                                        <i class="bi bi-bell me-2"></i>
                                        <?php echo $notification['message']; ?>
                                        <small class="text-muted d-block">
                                            <?php echo date('F j, Y g:i a', strtotime($notification['created_at'])); ?>
                                        </small>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="notification_id" value="<?php echo $notification['notification_id']; ?>">
                                            <button type="submit" name="delete_notification" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted mb-0">No recent notifications</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>