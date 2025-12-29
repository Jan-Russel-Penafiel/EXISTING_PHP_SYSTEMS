<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    header("Location: ../index.php");
    exit();
}

$landlord_id = $_SESSION['user_id'];
$tenant_id = isset($_GET['tenant_id']) ? (int)$_GET['tenant_id'] : 0;

// Verify tenant belongs to landlord's properties
$query = "SELECT t.*, u.username, u.email, un.unit_number, un.unit_id,
          p.property_name, p.property_id, p.address,
          DATE_FORMAT(t.lease_start, '%Y-%m-%d') as formatted_lease_start,
          DATE_FORMAT(t.lease_end, '%Y-%m-%d') as formatted_lease_end
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE t.tenant_id = ? AND p.landlord_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $tenant_id, $landlord_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$tenant = mysqli_fetch_assoc($result)) {
    header("Location: manage-tenants.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Details - Tenantrix</title>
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
        .detail-card {
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="manage-tenants.php">Tenants</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tenant Details</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Tenant Details</h2>
                    <div>
                        <button class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#editTenantModal">
                            <i class="bi bi-pencil me-2"></i>Edit Tenant
                        </button>
                        <a href="manage-tenants.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to Tenants
                        </a>
                    </div>
                </div>

                <!-- Tenant Information -->
                <div class="row">
                    <!-- Personal Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card detail-card h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="bi bi-person me-2"></i>Personal Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Name:</th>
                                        <td><?php echo htmlspecialchars($tenant['username']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td><?php echo htmlspecialchars($tenant['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Access Code:</th>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($tenant['access_code']); ?></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Lease Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card detail-card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="bi bi-calendar-check me-2"></i>Lease Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Start Date:</th>
                                        <td><?php echo $tenant['formatted_lease_start']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>End Date:</th>
                                        <td><?php echo $tenant['formatted_lease_end']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <?php
                                            $today = new DateTime();
                                            $end_date = new DateTime($tenant['lease_end']);
                                            $days_remaining = $end_date->diff($today)->days;
                                            
                                            if ($today > $end_date) {
                                                echo '<span class="badge bg-danger">Expired</span>';
                                            } elseif ($days_remaining <= 30) {
                                                echo '<span class="badge bg-warning">Expiring Soon</span>';
                                            } else {
                                                echo '<span class="badge bg-success">Active</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Property Information -->
                    <div class="col-md-12 mb-4">
                        <div class="card detail-card">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="bi bi-building me-2"></i>Property Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="30%">Property:</th>
                                                <td><?php echo htmlspecialchars($tenant['property_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Unit Number:</th>
                                                <td><?php echo htmlspecialchars($tenant['unit_number']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Address:</th>
                                                <td><?php echo htmlspecialchars($tenant['address']); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Tenant Modal -->
    <div class="modal fade" id="editTenantModal" tabindex="-1" aria-labelledby="editTenantModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTenantModalLabel">Edit Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editTenantForm">
                        <input type="hidden" name="tenant_id" value="<?php echo $tenant['tenant_id']; ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Name</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($tenant['username']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($tenant['email']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="lease_start" class="form-label">Lease Start Date</label>
                            <input type="date" class="form-control" id="lease_start" name="lease_start" value="<?php echo $tenant['formatted_lease_start']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="lease_end" class="form-label">Lease End Date</label>
                            <input type="date" class="form-control" id="lease_end" name="lease_end" value="<?php echo $tenant['formatted_lease_end']; ?>">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveTenantChanges()">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function saveTenantChanges() {
            $.ajax({
                url: 'update_tenant.php',
                type: 'POST',
                data: $('#editTenantForm').serialize(),
                success: function(response) {
                    if (response === 'success') {
                        alert('Tenant information updated successfully');
                        location.reload();
                    } else {
                        alert('Error updating tenant information');
                    }
                },
                error: function() {
                    alert('An error occurred while updating tenant information');
                }
            });
        }
    </script>
</body>
</html>