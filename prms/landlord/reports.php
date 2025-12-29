<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    header("Location: ../index.php");
    exit();
}

$landlord_id = $_SESSION['user_id'];

// Get properties for filter
$query = "SELECT property_id, property_name FROM properties WHERE landlord_id = '$landlord_id'";
$properties = mysqli_query($conn, $query);

// Handle report generation
$report_data = null;
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$property_id = isset($_GET['property_id']) ? (int)$_GET['property_id'] : 0;

if ($report_type) {
    switch ($report_type) {
        case 'tenants':
            $query = "SELECT t.*, u.username, u.email, un.unit_number, p.property_name,
                     DATE_FORMAT(t.lease_start, '%Y-%m-%d') as lease_start,
                     DATE_FORMAT(t.lease_end, '%Y-%m-%d') as lease_end
                     FROM tenants t
                     JOIN users u ON t.user_id = u.user_id
                     JOIN units un ON t.unit_id = un.unit_id
                     JOIN properties p ON un.property_id = p.property_id
                     WHERE p.landlord_id = '$landlord_id'";
            if ($property_id) {
                $query .= " AND p.property_id = '$property_id'";
            }
            $query .= " ORDER BY p.property_name, un.unit_number";
            break;

        case 'maintenance':
            $query = "SELECT mr.*, t.tenant_id, u.username, un.unit_number, p.property_name,
                     DATE_FORMAT(mr.created_at, '%Y-%m-%d') as request_date
                     FROM maintenance_requests mr
                     JOIN tenants t ON mr.tenant_id = t.tenant_id
                     JOIN users u ON t.user_id = u.user_id
                     JOIN units un ON t.unit_id = un.unit_id
                     JOIN properties p ON un.property_id = p.property_id
                     WHERE p.landlord_id = '$landlord_id'";
            if ($property_id) {
                $query .= " AND p.property_id = '$property_id'";
            }
            $query .= " ORDER BY mr.created_at DESC";
            break;

        case 'occupancy':
            $query = "SELECT p.property_name,
                     COUNT(un.unit_id) as total_units,
                     SUM(CASE WHEN un.status = 'occupied' THEN 1 ELSE 0 END) as occupied_units,
                     (SUM(CASE WHEN un.status = 'occupied' THEN 1 ELSE 0 END) / COUNT(un.unit_id) * 100) as occupancy_rate
                     FROM properties p
                     LEFT JOIN units un ON p.property_id = un.property_id
                     WHERE p.landlord_id = '$landlord_id'";
            if ($property_id) {
                $query .= " AND p.property_id = '$property_id'";
            }
            $query .= " GROUP BY p.property_id, p.property_name";
            break;
    }

    $report_data = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Tenantrix</title>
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
        .report-card {
            transition: transform 0.2s;
            cursor: pointer;
        }
        .report-card:hover {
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
                            <a href="reports.php" class="nav-link active">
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
                <h2 class="mb-4">Reports</h2>

                <?php if (!$report_type): ?>
                <!-- Report Types -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card report-card" onclick="location.href='?report_type=tenants'">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-people me-2"></i>Tenant Report</h5>
                                <p class="card-text">View detailed information about all tenants</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card report-card" onclick="location.href='?report_type=maintenance'">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-tools me-2"></i>Maintenance Report</h5>
                                <p class="card-text">Track maintenance requests and their status</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card report-card" onclick="location.href='?report_type=occupancy'">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-graph-up me-2"></i>Occupancy Report</h5>
                                <p class="card-text">View occupancy rates across properties</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- Report Filters and Data -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <input type="hidden" name="report_type" value="<?php echo $report_type; ?>">
                            <div class="col-md-4">
                                <label class="form-label">Property Filter</label>
                                <select class="form-select" name="property_id" onchange="this.form.submit()">
                                    <option value="">All Properties</option>
                                    <?php while ($property = mysqli_fetch_assoc($properties)): ?>
                                        <option value="<?php echo $property['property_id']; ?>" 
                                                <?php echo $property_id == $property['property_id'] ? 'selected' : ''; ?>>
                                            <?php echo $property['property_name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Report Data -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <?php if ($report_type == 'tenants'): ?>
                                    <thead>
                                        <tr>
                                            <th>Tenant Name</th>
                                            <th>Email</th>
                                            <th>Property</th>
                                            <th>Unit</th>
                                            <th>Lease Period</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($report_data)): ?>
                                            <tr>
                                                <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php echo $row['property_name']; ?></td>
                                                <td><?php echo $row['unit_number']; ?></td>
                                                <td><?php echo $row['lease_start'] . ' to ' . $row['lease_end']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>

                                <?php elseif ($report_type == 'maintenance'): ?>
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Property</th>
                                            <th>Unit</th>
                                            <th>Tenant</th>
                                            <th>Issue</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($report_data)): ?>
                                            <tr>
                                                <td><?php echo $row['request_date']; ?></td>
                                                <td><?php echo $row['property_name']; ?></td>
                                                <td><?php echo $row['unit_number']; ?></td>
                                                <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $row['issue_description']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $row['status'] == 'pending' ? 'warning' : 
                                                            ($row['status'] == 'in_progress' ? 'info' : 'success'); 
                                                    ?>">
                                                        <?php echo ucfirst($row['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>

                                <?php elseif ($report_type == 'occupancy'): ?>
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Total Units</th>
                                            <th>Occupied Units</th>
                                            <th>Occupancy Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($report_data)): ?>
                                            <tr>
                                                <td><?php echo $row['property_name']; ?></td>
                                                <td><?php echo $row['total_units']; ?></td>
                                                <td><?php echo $row['occupied_units']; ?></td>
                                                <td><?php echo round($row['occupancy_rate'], 1); ?>%</td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="reports.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Reports
                    </a>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Report
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>