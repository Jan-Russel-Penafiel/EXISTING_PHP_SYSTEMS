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

// Verify unit exists and belongs to landlord's property
if (!isset($_GET['unit_id'])) {
    header("Location: manage-properties.php");
    exit();
}

$unit_id = mysqli_real_escape_string($conn, $_GET['unit_id']);
$unit_query = "SELECT u.*, p.property_name, p.landlord_id 
               FROM units u 
               JOIN properties p ON u.property_id = p.property_id 
               WHERE u.unit_id = '$unit_id'";
$unit_result = mysqli_query($conn, $unit_query);

if (!$unit_result || mysqli_num_rows($unit_result) === 0) {
    header("Location: manage-properties.php");
    exit();
}

$unit = mysqli_fetch_assoc($unit_result);

// Verify property belongs to landlord
if ($unit['landlord_id'] != $landlord_id) {
    header("Location: manage-properties.php");
    exit();
}

// Fetch all tenants
$tenants_query = "SELECT u.user_id, u.username, u.email 
                  FROM users u 
                  WHERE u.user_type = 'tenant' 
                  AND u.user_id NOT IN (SELECT user_id FROM tenants)";
$tenants_result = mysqli_query($conn, $tenants_query);

// Handle tenant assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_tenant'])) {
    $user_id = mysqli_real_escape_string($conn, $_POST['tenant']);
    $lease_start = mysqli_real_escape_string($conn, $_POST['lease_start']);
    $lease_end = mysqli_real_escape_string($conn, $_POST['lease_end']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Generate unique access code
        do {
            $access_code = strtoupper(substr(md5(uniqid()), 0, 8));
            $check_code = mysqli_query($conn, "SELECT tenant_id FROM tenants WHERE access_code = '$access_code'");
        } while (mysqli_num_rows($check_code) > 0);
        
        // Create tenant record
        $insert_tenant = "INSERT INTO tenants (user_id, unit_id, lease_start, lease_end, access_code) 
                         VALUES ('$user_id', '$unit_id', '$lease_start', '$lease_end', '$access_code')";
        mysqli_query($conn, $insert_tenant);
        
        // Update unit status
        $update_unit = "UPDATE units SET status = 'occupied' WHERE unit_id = '$unit_id'";
        mysqli_query($conn, $update_unit);
        
        // Send notification to new tenant
        $notification = "You have been assigned to Unit {$unit['unit_number']} at {$unit['property_name']}. ";
        sendNotification($user_id, $notification);
        
        mysqli_commit($conn);
        $success_message = "Tenant assigned successfully! Access code: $access_code";
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error_message = "Error assigning tenant: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Tenant - Unit <?php echo htmlspecialchars($unit['unit_number']); ?> - Tenantrix</title>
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
                        <li class="breadcrumb-item"><a href="manage-units.php?property_id=<?php echo $unit['property_id']; ?>"><?php echo htmlspecialchars($unit['property_name']); ?></a></li>
                        <li class="breadcrumb-item active">Assign Tenant to Unit <?php echo htmlspecialchars($unit['unit_number']); ?></li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Assign Tenant to Unit <?php echo htmlspecialchars($unit['unit_number']); ?></h2>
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

                <!-- Tenant Assignment Form -->
                <div class="card">
                    <div class="card-body">
                        <form method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Select Tenant</label>
                                <select class="form-select" name="tenant" required>
                                    <option value="">Choose a tenant...</option>
                                    <?php while ($tenant = mysqli_fetch_assoc($tenants_result)): ?>
                                        <option value="<?php echo $tenant['user_id']; ?>">
                                            <?php echo htmlspecialchars($tenant['username'] . ' (' . $tenant['email'] . ')'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <div class="invalid-feedback">Please select a tenant.</div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Lease Start Date</label>
                                    <input type="date" class="form-control" name="lease_start" required 
                                           min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Lease End Date</label>
                                    <input type="date" class="form-control" name="lease_end" required 
                                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Monthly Rent</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control" value="<?php echo number_format($unit['monthly_rent'], 2); ?>" disabled>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="assign_tenant" class="btn btn-primary">
                                    <i class="bi bi-person-plus me-2"></i>Assign Tenant
                                </button>
                                <a href="manage-units.php?property_id=<?php echo $unit['property_id']; ?>" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Back to Units
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()

        // Ensure lease end date is after start date
        document.querySelector('input[name="lease_start"]').addEventListener('change', function(e) {
            document.querySelector('input[name="lease_end"]').min = e.target.value;
        });
    </script>
</body>
</html>