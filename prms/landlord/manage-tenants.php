<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    header("Location: ../index.php");
    exit();
}

$landlord_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle tenant addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tenant'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $unit_id = (int)$_POST['unit_id'];
    $lease_start = mysqli_real_escape_string($conn, $_POST['lease_start']);
    $lease_end = mysqli_real_escape_string($conn, $_POST['lease_end']);
    // Generate unique access code
    do {
        $access_code = strtoupper(substr(md5(uniqid()), 0, 8));
        $check_code = mysqli_query($conn, "SELECT tenant_id FROM tenants WHERE access_code = '$access_code'");
    } while (mysqli_num_rows($check_code) > 0);

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Create user account
        $query = "INSERT INTO users (username, email, password, user_type) VALUES ('$username', '$email', '$password', 'tenant')";
        mysqli_query($conn, $query);
        $user_id = mysqli_insert_id($conn);

        // Create tenant record
        $query = "INSERT INTO tenants (user_id, unit_id, lease_start, lease_end, access_code) 
                  VALUES ('$user_id', '$unit_id', '$lease_start', '$lease_end', '$access_code')";
        mysqli_query($conn, $query);

        // Update unit status
        $query = "UPDATE units SET status = 'occupied' WHERE unit_id = '$unit_id'";
        mysqli_query($conn, $query);

        mysqli_commit($conn);
        $success_message = "Tenant added successfully! Access Code: " . $access_code;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error_message = "Error adding tenant: " . $e->getMessage();
    }
}

// Handle tenant deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_tenant'])) {
    $tenant_id = (int)$_POST['tenant_id'];

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Get user_id and unit_id for the tenant
        $query = "SELECT user_id, unit_id FROM tenants WHERE tenant_id = '$tenant_id'";
        $result = mysqli_query($conn, $query);
        $tenant_data = mysqli_fetch_assoc($result);

        if (!$tenant_data) {
            throw new Exception("Tenant not found");
        }

        $user_id = $tenant_data['user_id'];
        $unit_id = $tenant_data['unit_id'];

        // Delete associated payments
        $query = "DELETE FROM payments WHERE tenant_id = '$tenant_id'";
        mysqli_query($conn, $query);

        // Delete associated notifications
        $query = "DELETE FROM notifications WHERE user_id = '$user_id'";
        mysqli_query($conn, $query);

        // Delete tenant record
        $query = "DELETE FROM tenants WHERE tenant_id = '$tenant_id'";
        mysqli_query($conn, $query);

        // Delete user account
        $query = "DELETE FROM users WHERE user_id = '$user_id'";
        mysqli_query($conn, $query);

        // Update unit status
        $query = "UPDATE units SET status = 'vacant' WHERE unit_id = '$unit_id'";
        mysqli_query($conn, $query);

        mysqli_commit($conn);
        $success_message = "Tenant deleted successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error_message = "Error deleting tenant: " . $e->getMessage();
    }
}

// Get all tenants for this landlord's properties
$query = "SELECT t.*, u.username, u.email, un.unit_number, p.property_name,
          DATE_FORMAT(t.lease_start, '%Y-%m-%d') as formatted_lease_start,
          DATE_FORMAT(t.lease_end, '%Y-%m-%d') as formatted_lease_end
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE p.landlord_id = '$landlord_id'
          ORDER BY p.property_name, un.unit_number";
$tenants = mysqli_query($conn, $query);

// Get available units for new tenant assignment
$query = "SELECT u.unit_id, u.unit_number, p.property_name 
          FROM units u
          JOIN properties p ON u.property_id = p.property_id
          WHERE p.landlord_id = '$landlord_id' AND u.status = 'vacant'
          ORDER BY p.property_name, u.unit_number";
$available_units = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tenants - Tenantrix</title>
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
                            <a href="manage-properties.php" class="nav-link">
                                <i class="bi bi-building me-2"></i> Properties
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="manage-tenants.php" class="nav-link active">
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Manage Tenants</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTenantModal">
                        <i class="bi bi-plus-circle me-2"></i>Add New Tenant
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

                <!-- Tenants List -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Property</th>
                                        <th>Unit</th>
                                        <th>Lease Period</th>
                                        <th>Access Code</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($tenants) > 0): ?>
                                        <?php while ($tenant = mysqli_fetch_assoc($tenants)): ?>
                                            <tr>
                                                <td><?php echo $tenant['username']; ?></td>
                                                <td><?php echo $tenant['email']; ?></td>
                                                <td><?php echo $tenant['property_name']; ?></td>
                                                <td><?php echo $tenant['unit_number']; ?></td>
                                                <td>
                                                    <?php echo $tenant['formatted_lease_start']; ?> to 
                                                    <?php echo $tenant['formatted_lease_end']; ?>
                                                </td>
                                                <td><?php echo $tenant['access_code']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-info" onclick="viewDetails(<?php echo $tenant['tenant_id']; ?>)">
                                                        <i class="bi bi-eye"></i> View
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteTenant(<?php echo $tenant['tenant_id']; ?>)">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No tenants found</td>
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

    <!-- Add Tenant Modal -->
    <div class="modal fade" id="addTenantModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Unit</label>
                            <select class="form-select" name="unit_id" required>
                                <option value="">Select Unit</option>
                                <?php while ($unit = mysqli_fetch_assoc($available_units)): ?>
                                    <option value="<?php echo $unit['unit_id']; ?>">
                                        <?php echo $unit['property_name'] . ' - Unit ' . $unit['unit_number']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lease Start Date</label>
                            <input type="date" class="form-control" name="lease_start" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lease End Date</label>
                            <input type="date" class="form-control" name="lease_end" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_tenant" class="btn btn-primary">Add Tenant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Tenant Modal -->
    <div class="modal fade" id="deleteTenantModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_tenant_id" name="tenant_id">
                        <p>Are you sure you want to delete this tenant? This action cannot be undone and will:</p>
                        <ul>
                            <li>Remove the tenant's account</li>
                            <li>Delete all tenant records</li>
                            <li>Set the unit status to vacant</li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_tenant" class="btn btn-danger">Delete Tenant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewDetails(tenantId) {
            window.location.href = `tenant-details.php?tenant_id=${tenantId}`;
        }

        function deleteTenant(tenantId) {
            document.getElementById('delete_tenant_id').value = tenantId;
            var modal = new bootstrap.Modal(document.getElementById('deleteTenantModal'));
            modal.show();
        }
    </script>
</body>
</html>