<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all appointments with duration from services table
$sql = "SELECT appointments.*, users.name as client_name, users.email as client_email, 
                services.name as service_name, services.duration as service_duration 
        FROM appointments 
        JOIN users ON appointments.user_id = users.id 
        JOIN services ON appointments.service_id = services.id 
        ORDER BY appointments.date DESC, appointments.time DESC";
$result = mysqli_query($conn, $sql);

// Fetch appointment statistics
$stats_sql = "SELECT 
                COUNT(*) as total_appointments,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_appointments,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments,
                SUM(CASE WHEN paid = 1 THEN 1 ELSE 0 END) as paid_appointments
              FROM appointments";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="manage_availability.php">Manage Availability</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_services.php">Manage Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_appointments.php">Manage Appointments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_clients.php">Manage Clients</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2>Appointment Statistics</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Appointments</h5>
                    <p class="card-text"><?php echo $stats['total_appointments']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Confirmed Appointments</h5>
                    <p class="card-text"><?php echo $stats['confirmed_appointments']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Cancelled Appointments</h5>
                    <p class="card-text"><?php echo $stats['cancelled_appointments']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Paid Appointments</h5>
                    <p class="card-text"><?php echo $stats['paid_appointments']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="mt-5">All Appointments</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Email</th>
                <th>Service</th>
                <th>Duration (minutes)</th>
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
                <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                <td><?php echo htmlspecialchars($row['client_email']); ?></td>
                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                <td><?php echo $row['service_duration']; ?> minutes</td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['time']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['paid'] ? 'Yes' : 'No'; ?></td>
                <td>
                    <a href="edit_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
