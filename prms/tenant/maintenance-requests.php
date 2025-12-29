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

// Get tenant information
$query = "SELECT t.*, un.unit_number, p.property_name 
          FROM tenants t
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE t.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$tenant_info = mysqli_fetch_assoc($result);

// Handle new maintenance request submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $issue_description = sanitize($_POST['issue_description']);
    $tenant_id = $tenant_info['tenant_id'];
    $unit_id = $tenant_info['unit_id'];

    $query = "INSERT INTO maintenance_requests (tenant_id, unit_id, issue_description, status) 
              VALUES ('$tenant_id', '$unit_id', '$issue_description', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        // Send notification to landlord
        $landlord_query = "SELECT user_id FROM properties p 
                          JOIN units u ON p.property_id = u.property_id 
                          WHERE u.unit_id = '{$tenant_info['unit_id']}'";
        $landlord_result = mysqli_query($conn, $landlord_query);
        $landlord = mysqli_fetch_assoc($landlord_result);
        
        if ($landlord) {
            $notification_message = "New maintenance request from Unit {$tenant_info['unit_number']} at {$tenant_info['property_name']}";
            sendNotification($landlord['user_id'], $notification_message);
        }
        
        $success_message = "Maintenance request submitted successfully!";
    } else {
        $error_message = "Error submitting request: " . mysqli_error($conn);
    }
}

// Get all maintenance requests for this tenant
$query = "SELECT *, DATE_FORMAT(created_at, '%Y-%m-%d') as formatted_date 
          FROM maintenance_requests 
          WHERE tenant_id = '" . ($tenant_info['tenant_id'] ?? '') . "'
          ORDER BY created_at DESC";
$maintenance_requests = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Requests - Tenantrix</title>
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
                            <a href="maintenance-requests.php" class="nav-link active">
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Maintenance Requests</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRequestModal">
                        <i class="bi bi-plus-circle me-2"></i>New Request
                    </button>
                </div>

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

                <!-- Maintenance Requests List -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Issue Description</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($maintenance_requests) > 0): ?>
                                        <?php while ($request = mysqli_fetch_assoc($maintenance_requests)): ?>
                                            <tr>
                                                <td><?php echo $request['formatted_date']; ?></td>
                                                <td><?php echo $request['issue_description']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $request['status'] == 'completed' ? 'success' : 
                                                            ($request['status'] == 'pending' ? 'warning' : 'info'); 
                                                    ?>">
                                                        <?php echo ucfirst($request['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('Y-m-d H:i', strtotime($request['updated_at'])); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No maintenance requests found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Request Modal -->
    <div class="modal fade" id="newRequestModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Maintenance Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Property</label>
                            <input type="text" class="form-control" value="<?php echo $tenant_info['property_name']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Unit</label>
                            <input type="text" class="form-control" value="<?php echo $tenant_info['unit_number']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Issue Description</label>
                            <textarea class="form-control" name="issue_description" rows="4" required></textarea>
                            <div class="form-text">Please provide detailed information about the maintenance issue.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="submit_request" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>