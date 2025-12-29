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

// Verify property belongs to landlord and get property info
if (!isset($_GET['property_id'])) {
    header("Location: manage-properties.php");
    exit();
}

$property_id = mysqli_real_escape_string($conn, $_GET['property_id']);
$property_query = "SELECT * FROM properties WHERE property_id = '$property_id' AND landlord_id = '$landlord_id'";
$property_result = mysqli_query($conn, $property_query);

if (!$property_result || mysqli_num_rows($property_result) === 0) {
    header("Location: manage-properties.php");
    exit();
}

$property = mysqli_fetch_assoc($property_result);

// Handle unit addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_unit'])) {
    $unit_number = htmlspecialchars($_POST['unit_number'], ENT_QUOTES, 'UTF-8');
    $monthly_rent = (float)$_POST['monthly_rent'];
    
    $query = "INSERT INTO units (property_id, unit_number, monthly_rent, status) 
              VALUES ('$property_id', '$unit_number', '$monthly_rent', 'vacant')";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Unit added successfully!";
    } else {
        $error_message = "Error adding unit: " . mysqli_error($conn);
    }
}

// Handle unit status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $unit_id = mysqli_real_escape_string($conn, $_POST['unit_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE units SET status = '$status' WHERE unit_id = '$unit_id' AND property_id = '$property_id'";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Unit status updated successfully!";
    } else {
        $error_message = "Error updating unit status: " . mysqli_error($conn);
    }
}

// Handle unit edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_unit'])) {
    $unit_id = mysqli_real_escape_string($conn, $_POST['unit_id']);
    $unit_number = htmlspecialchars($_POST['unit_number'], ENT_QUOTES, 'UTF-8');
    $monthly_rent = (float)$_POST['monthly_rent'];
    
    $query = "UPDATE units SET unit_number = '$unit_number', monthly_rent = '$monthly_rent' 
              WHERE unit_id = '$unit_id' AND property_id = '$property_id'";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Unit updated successfully!";
    } else {
        $error_message = "Error updating unit: " . mysqli_error($conn);
    }
}

// Get all units for this property
$query = "SELECT u.*, 
          COALESCE(t.tenant_id, 0) as has_tenant,
          COALESCE(CONCAT(us.username, ' (', us.email, ')'), '') as tenant_info
          FROM units u 
          LEFT JOIN tenants t ON u.unit_id = t.unit_id AND t.lease_end >= CURDATE()
          LEFT JOIN users us ON t.user_id = us.user_id
          WHERE u.property_id = '$property_id'
          ORDER BY u.unit_number";
$units = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Units - <?php echo htmlspecialchars($property['property_name']); ?> - Tenantrix</title>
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
                            <a href="manage-properties.php" class="nav-link active">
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="manage-properties.php">Properties</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($property['property_name']); ?></li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Manage Units - <?php echo htmlspecialchars($property['property_name']); ?></h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUnitModal">
                        <i class="bi bi-plus-circle me-2"></i>Add New Unit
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

                <!-- Units List -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Unit Number</th>
                                        <th>Monthly Rent</th>
                                        <th>Status</th>
                                        <th>Current Tenant</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($units) > 0): ?>
                                        <?php while ($unit = mysqli_fetch_assoc($units)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($unit['unit_number']); ?></td>
                                                <td>₱<?php echo number_format($unit['monthly_rent'], 2); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $unit['status'] === 'vacant' ? 'success' : 'warning'; ?>">
                                                        <?php echo ucfirst($unit['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $unit['tenant_info']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-warning me-2" onclick="editUnit(<?php echo $unit['unit_id']; ?>, '<?php echo htmlspecialchars($unit['unit_number'], ENT_QUOTES); ?>', <?php echo $unit['monthly_rent']; ?>)">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                    <?php if ($unit['status'] === 'vacant'): ?>
                                                        <button class="btn btn-sm btn-success" onclick="assignTenant(<?php echo $unit['unit_id']; ?>)">
                                                            <i class="bi bi-person-plus"></i> Assign Tenant
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No units found</td>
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

    <!-- Add Unit Modal -->
    <div class="modal fade" id="addUnitModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Unit Number</label>
                            <input type="text" class="form-control" name="unit_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Monthly Rent</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control" name="monthly_rent" min="0" step="0.01" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_unit" class="btn btn-primary">Add Unit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Unit Modal -->
    <div class="modal fade" id="editUnitModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="unit_id" id="edit_unit_id">
                        <div class="mb-3">
                            <label class="form-label">Unit Number</label>
                            <input type="text" class="form-control" name="unit_number" id="edit_unit_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Monthly Rent</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control" name="monthly_rent" id="edit_monthly_rent" min="0" step="0.01" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="edit_unit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editUnit(unitId, unitNumber, monthlyRent) {
            document.getElementById('edit_unit_id').value = unitId;
            document.getElementById('edit_unit_number').value = unitNumber;
            document.getElementById('edit_monthly_rent').value = monthlyRent;
            var editUnitModal = new bootstrap.Modal(document.getElementById('editUnitModal'));
            editUnitModal.show();
        }

        function assignTenant(unitId) {
            window.location.href = `assign-tenant.php?unit_id=${unitId}`;
        }
    </script>
</body>
</html>