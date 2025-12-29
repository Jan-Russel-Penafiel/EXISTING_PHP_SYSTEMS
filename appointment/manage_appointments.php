<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle appointment status update
if (isset($_POST['update_status'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    $update_sql = "UPDATE appointments SET status = '$new_status' WHERE id = $appointment_id";
    if (mysqli_query($conn, $update_sql)) {
        $success = "Appointment status updated successfully.";
    } else {
        $error = "Error updating appointment status: " . mysqli_error($conn);
    }
}

// Handle appointment deletion
if (isset($_GET['delete'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_sql = "DELETE FROM appointments WHERE id = $appointment_id";
    if (mysqli_query($conn, $delete_sql)) {
        $success = "Appointment deleted successfully.";
    } else {
        $error = "Error deleting appointment: " . mysqli_error($conn);
    }
}

// Search and filter functionality
$search_term = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : '';
$filter_status = isset($_POST['filter_status']) ? mysqli_real_escape_string($conn, $_POST['filter_status']) : '';

// SQL Query for fetching appointments based on search and filter criteria
$sql = "SELECT appointments.*, users.name as client_name, users.email as client_email, services.name as service_name 
        FROM appointments 
        JOIN users ON appointments.user_id = users.id 
        JOIN services ON appointments.service_id = services.id 
        WHERE (users.name LIKE '%$search_term%' OR services.name LIKE '%$search_term%')";

if ($filter_status != '') {
    $sql .= " AND appointments.status = '$filter_status'";
}

$sql .= " ORDER BY appointments.date DESC, appointments.time DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="manage_availability.php">Manage Availability</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_services.php">Manage Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_appointments.php">Manage Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_clients.php">Manage Clients</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Manage Appointments</h2>
        <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
        <?php if (isset($success)) echo "<p class='text-success'>$success</p>"; ?>

        <!-- Search and Filter Form -->
        <form method="POST" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by Client or Service" value="<?php echo htmlspecialchars($search_term); ?>">
                </div>
                <div class="col-md-4">
                    <select name="filter_status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $filter_status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="cancelled" <?php echo $filter_status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Search & Filter</button>
                </div>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Paid</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['client_name']); ?> (<?php echo htmlspecialchars($row['client_email']); ?>)</td>
                        <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['time']; ?></td>
                        <td>
                            <form action="" method="post" class="d-inline">
                                <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                                <select name="new_status" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $row['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td><?php echo $row['paid'] ? 'Yes' : 'No'; ?></td>
                        <td>
                            <a href="view_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">View</a>
                            <a href="edit_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this appointment? This action cannot be undone.')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
