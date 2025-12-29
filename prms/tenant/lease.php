<?php
require_once '../config.php';

// Check if user is logged in and is a tenant
if (!isLoggedIn() || !isTenant()) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Get tenant and lease information
$query = "SELECT t.*, u.username, u.email, un.unit_number, un.monthly_rent, p.property_name,
          DATE_FORMAT(t.lease_start, '%Y-%m-%d') as formatted_lease_start,
          DATE_FORMAT(t.lease_end, '%Y-%m-%d') as formatted_lease_end
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE t.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$tenant_info = mysqli_fetch_assoc($result);

if (!$tenant_info) {
    $error_message = "Unable to retrieve tenant information. Please contact support.";
} else {
    // Calculate remaining days in lease
    $lease_end = new DateTime($tenant_info['lease_end']);
    $today = new DateTime();
    $days_remaining = $today->diff($lease_end)->days;
    $lease_status = $today <= $lease_end ? 'active' : 'expired';

    // Handle lease renewal request
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_renewal'])) {
        // Send notification to landlord
        $landlord_query = "SELECT user_id FROM properties p 
                          JOIN units u ON p.property_id = u.property_id 
                          WHERE u.unit_id = '{$tenant_info['unit_id']}'";
        $landlord_result = mysqli_query($conn, $landlord_query);
        $landlord = mysqli_fetch_assoc($landlord_result);
        
        if ($landlord) {
            $notification_message = "Lease renewal request from Unit {$tenant_info['unit_number']} at {$tenant_info['property_name']}";
            sendNotification($landlord['user_id'], $notification_message);
            $success_message = "Lease renewal request sent to landlord!";
        } else {
            $error_message = "Error sending renewal request.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lease Information - Tenantrix</title>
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
        .lease-info {
            transition: transform 0.2s;
        }
        .lease-info:hover {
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
                            <a href="dashboard.php" class="nav-link">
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
                            <a href="lease.php" class="nav-link active">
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
                <h2 class="mb-4">Lease Information</h2>

                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($tenant_info): ?>
                    <!-- Lease Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card lease-info">
                                <div class="card-body">
                                    <h5 class="card-title">Lease Status</h5>
                                    <div class="mb-3">
                                        <span class="badge bg-<?php echo $lease_status === 'active' ? 'success' : 'danger'; ?> mb-2">
                                            <?php echo ucfirst($lease_status); ?>
                                        </span>
                                        <?php if ($lease_status === 'active'): ?>
                                            <p class="mb-0"><?php echo $days_remaining; ?> days remaining</p>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-1"><strong>Start Date:</strong> <?php echo $tenant_info['formatted_lease_start']; ?></p>
                                    <p class="mb-1"><strong>End Date:</strong> <?php echo $tenant_info['formatted_lease_end']; ?></p>
                                    <p class="mb-0"><strong>Monthly Rent:</strong> ₱<?php echo number_format($tenant_info['monthly_rent'], 2); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card lease-info">
                                <div class="card-body">
                                    <h5 class="card-title">Property Information</h5>
                                    <p class="mb-1"><strong>Property:</strong> <?php echo $tenant_info['property_name']; ?></p>
                                    <p class="mb-1"><strong>Unit:</strong> <?php echo $tenant_info['unit_number']; ?></p>
                                    <p class="mb-0"><strong>Access Code:</strong> <?php echo $tenant_info['access_code']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lease Terms -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Lease Terms and Conditions</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h6>1. Rent Payment</h6>
                                <p>Monthly rent of ₱<?php echo number_format($tenant_info['monthly_rent'], 2); ?> is due on the 1st of each month.</p>
                            </div>
                            <div class="mb-4">
                                <h6>2. Security Deposit</h6>
                                <p>A security deposit equal to one month's rent is required and will be returned upon move-out, subject to property condition.</p>
                            </div>
                            <div class="mb-4">
                                <h6>3. Maintenance</h6>
                                <p>Tenants must report maintenance issues promptly through the maintenance request system.</p>
                            </div>
                            <div class="mb-4">
                                <h6>4. Lease Renewal</h6>
                                <p>Lease renewal requests should be submitted at least 30 days before the lease end date.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Lease Actions -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Lease Actions</h5>
                            <?php if ($days_remaining <= 60 && $lease_status === 'active'): ?>
                                <form method="POST" class="d-inline">
                                    <button type="submit" name="request_renewal" class="btn btn-primary">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Request Lease Renewal
                                    </button>
                                </form>
                            <?php endif; ?>
                            <button class="btn btn-secondary" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i>Print Lease Details
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>