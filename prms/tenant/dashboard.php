<?php
require_once '../config.php';

// Check if user is logged in and is a tenant
if (!isLoggedIn() || !isTenant()) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get tenant information
$query = "SELECT t.*, u.username, u.email, un.unit_number, p.property_name,
          DATE_FORMAT(t.lease_start, '%Y-%m-%d') as formatted_lease_start,
          DATE_FORMAT(t.lease_end, '%Y-%m-%d') as formatted_lease_end
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          LEFT JOIN units un ON t.unit_id = un.unit_id
          LEFT JOIN properties p ON un.property_id = p.property_id
          WHERE t.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$tenant_info = mysqli_fetch_assoc($result);

// Get recent payments
$query = "SELECT *, DATE_FORMAT(payment_date, '%Y-%m-%d') as formatted_date 
          FROM payments 
          WHERE tenant_id = '" . ($tenant_info['tenant_id'] ?? '') . "'
          ORDER BY payment_date DESC LIMIT 5";
$recent_payments = mysqli_query($conn, $query);

// Get maintenance requests
$query = "SELECT *, DATE_FORMAT(created_at, '%Y-%m-%d') as formatted_date 
          FROM maintenance_requests 
          WHERE tenant_id = '" . ($tenant_info['tenant_id'] ?? '') . "'
          ORDER BY created_at DESC LIMIT 5";
$maintenance_requests = mysqli_query($conn, $query);

// Get notifications
$query = "SELECT *, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as formatted_date 
          FROM notifications 
          WHERE user_id = '$user_id'
          ORDER BY created_at DESC LIMIT 5";
$notifications = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - Tenantrix</title>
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
        .status-card {
            transition: transform 0.2s;
        }
        .status-card:hover {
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
                            <a href="maintenance-requests.php" class="nav-link">
                                <i class="bi bi-tools me-2"></i> Maintenance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="payments.php" class="nav-link">
                                <i class="bi bi-credit-card me-2"></i> Payments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="lease.php" class="nav-link">
                                <i class="bi bi-file-text me-2"></i> Lease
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
                <h2 class="mb-4">Welcome, <?php echo $_SESSION['username']; ?></h2>

                <!-- Property Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card status-card">
                            <div class="card-body">
                                <h5 class="card-title">Your Residence</h5>
                                <p class="mb-1"><strong>Property:</strong> <?php echo $tenant_info['property_name'] ?? 'Not assigned'; ?></p>
                                <p class="mb-1"><strong>Unit:</strong> <?php echo $tenant_info['unit_number'] ?? 'Not assigned'; ?></p>
                                <p class="mb-1"><strong>Lease Period:</strong> 
                                    <?php 
                                    echo ($tenant_info['formatted_lease_start'] ?? 'Not set') . ' to ' . 
                                         ($tenant_info['formatted_lease_end'] ?? 'Not set'); 
                                    ?>
                                </p>
                                <p class="mb-0"><strong>Access Code:</strong> <?php echo $tenant_info['access_code'] ?? 'Not set'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card status-card">
                            <div class="card-body">
                                <h5 class="card-title">Quick Actions</h5>
                                <div class="d-grid gap-2">
                                    <a href="maintenance-requests.php?action=new" class="btn btn-primary">
                                        <i class="bi bi-tools me-2"></i>Submit Maintenance Request
                                    </a>
                                    <a href="payments.php?action=new" class="btn btn-success">
                                        <i class="bi bi-credit-card me-2"></i>Make Payment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Payments -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recent Payments</h5>
                                <a href="payments.php" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($recent_payments) > 0): ?>
                                    <div class="list-group list-group-flush">
                                        <?php while ($payment = mysqli_fetch_assoc($recent_payments)): ?>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo ucfirst($payment['payment_type']); ?> Payment</h6>
                                                        <small class="text-muted"><?php echo $payment['formatted_date']; ?></small>
                                                    </div>
                                                    <span class="badge bg-<?php 
                                                        echo $payment['payment_status'] == 'completed' ? 'success' : 
                                                            ($payment['payment_status'] == 'pending' ? 'warning' : 'danger'); 
                                                    ?>">
                                                        $<?php echo number_format($payment['amount'], 2); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No recent payments</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance Requests -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Maintenance Requests</h5>
                                <a href="maintenance-requests.php" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($maintenance_requests) > 0): ?>
                                    <div class="list-group list-group-flush">
                                        <?php while ($request = mysqli_fetch_assoc($maintenance_requests)): ?>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo substr($request['issue_description'], 0, 50) . '...'; ?></h6>
                                                        <small class="text-muted"><?php echo $request['formatted_date']; ?></small>
                                                    </div>
                                                    <span class="badge bg-<?php 
                                                        echo $request['status'] == 'completed' ? 'success' : 
                                                            ($request['status'] == 'pending' ? 'warning' : 'info'); 
                                                    ?>">
                                                        <?php echo ucfirst($request['status']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No maintenance requests</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Notifications</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($notifications) > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php while ($notification = mysqli_fetch_assoc($notifications)): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php echo $notification['message']; ?></h6>
                                            <small class="text-muted"><?php echo $notification['formatted_date']; ?></small>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No notifications</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>