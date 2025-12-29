<?php
require_once '../config.php';

if (!isLoggedIn() || !isLandlord()) {
    header("Location: ../index.php");
    exit();
}

$landlord_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_property'])) {
        $property_name = htmlspecialchars($_POST['property_name'], ENT_QUOTES, 'UTF-8');
        $address = htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8');
        $total_units = (int)$_POST['total_units'];

        $query = "INSERT INTO properties (landlord_id, property_name, address, total_units) 
                  VALUES ('$landlord_id', '$property_name', '$address', '$total_units')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Property added successfully!";
        } else {
            $error_message = "Error adding property: " . mysqli_error($conn);
        }
    } elseif (isset($_POST['edit_property'])) {
        $property_id = (int)$_POST['property_id'];
        $property_name = htmlspecialchars($_POST['property_name'], ENT_QUOTES, 'UTF-8');
        $address = htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8');
        $total_units = (int)$_POST['total_units'];

        $query = "UPDATE properties SET property_name = '$property_name', address = '$address', total_units = '$total_units' 
                  WHERE property_id = '$property_id' AND landlord_id = '$landlord_id'";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Property updated successfully!";
        } else {
            $error_message = "Error updating property: " . mysqli_error($conn);
        }
    } elseif (isset($_POST['delete_property'])) {
        $property_id = (int)$_POST['property_id'];

        // Start transaction
        mysqli_begin_transaction($conn);

        try {
            // Delete associated tenants
            $query = "DELETE FROM tenants WHERE unit_id IN (SELECT unit_id FROM units WHERE property_id = '$property_id')";
            mysqli_query($conn, $query);

            // Delete associated units
            $query = "DELETE FROM units WHERE property_id = '$property_id'";
            mysqli_query($conn, $query);

            // Delete property record
            $query = "DELETE FROM properties WHERE property_id = '$property_id'";
            mysqli_query($conn, $query);

            mysqli_commit($conn);
            $success_message = "Property deleted successfully!";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error_message = "Error deleting property: " . $e->getMessage();
        }
    }
}

$query = "SELECT p.*, 
          (SELECT COUNT(*) FROM units u WHERE u.property_id = p.property_id) as total_units,
          (SELECT COUNT(*) FROM units u WHERE u.property_id = p.property_id AND u.status = 'occupied') as occupied_units
          FROM properties p 
          WHERE p.landlord_id = '$landlord_id'";
$properties = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - Tenantrix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .nav-link { color: #ffffff; }
        .nav-link:hover { background: #34495e; color: #ffffff; }
        .nav-link.active { background: #34495e; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="d-flex flex-column p-3">
                    <h4 class="text-white mb-4">Tenantrix</h4>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                        <li class="nav-item"><a href="manage-properties.php" class="nav-link active"><i class="bi bi-building me-2"></i> Properties</a></li>
                        <li class="nav-item"><a href="manage-tenants.php" class="nav-link"><i class="bi bi-people me-2"></i> Tenants</a></li>
                        <li class="nav-item"><a href="reports.php" class="nav-link"><i class="bi bi-file-text me-2"></i> Reports</a></li>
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

            <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Manage Properties</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPropertyModal">
                        <i class="bi bi-plus-circle me-2"></i>Add New Property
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

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Property Name</th>
                                        <th>Address</th>
                                        <th>Total Units</th>
                                        <th>Occupancy Rate</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($properties) > 0): ?>
                                        <?php while ($property = mysqli_fetch_assoc($properties)): ?>
                                            <tr>
                                                <td><?php echo $property['property_name']; ?></td>
                                                <td><?php echo $property['address']; ?></td>
                                                <td><?php echo $property['total_units']; ?></td>
                                                <td>
                                                    <?php 
                                                        $occupancy_rate = ($property['total_units'] > 0) 
                                                            ? round(($property['occupied_units'] / $property['total_units']) * 100) 
                                                            : 0;
                                                        echo $occupancy_rate . '%';
                                                    ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary me-2" onclick="viewUnits(<?php echo $property['property_id']; ?>)">
                                                        <i class="bi bi-door-open"></i> Units
                                                    </button>
                                                    <button class="btn btn-sm btn-warning me-2" onclick="editProperty(<?php echo $property['property_id']; ?>)">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteProperty(<?php echo $property['property_id']; ?>)">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No properties found</td>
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

    <div class="modal fade" id="addPropertyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Property</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Property Name</label>
                            <input type="text" class="form-control" name="property_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total Units</label>
                            <input type="number" class="form-control" name="total_units" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_property" class="btn btn-primary">Add Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editPropertyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Property</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="edit_property_id" name="property_id">
                        <div class="mb-3">
                            <label class="form-label">Property Name</label>
                            <input type="text" class="form-control" id="edit_property_name" name="property_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total Units</label>
                            <input type="number" class="form-control" id="edit_total_units" name="total_units"  required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="edit_property" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deletePropertyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Property</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_property_id" name="property_id">
                        <p>Are you sure you want to delete this property? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_property" class="btn btn-danger">Delete Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewUnits(propertyId) {
            window.location.href = `manage-units.php?property_id=${propertyId}`;
        }

        function editProperty(propertyId) {
            fetch(`get_property.php?property_id=${propertyId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_property_id').value = data.property_id;
                    document.getElementById('edit_property_name').value = data.property_name;
                    document.getElementById('edit_address').value = data.address;
                    document.getElementById('edit_total_units').value = data.total_units;
                    new bootstrap.Modal(document.getElementById('editPropertyModal')).show();
                })
                .catch(error => console.error('Error:', error));
        }

        function deleteProperty(propertyId) {
            document.getElementById('delete_property_id').value = propertyId;
            new bootstrap.Modal(document.getElementById('deletePropertyModal')).show();
        }
    </script>
</body>
</html>