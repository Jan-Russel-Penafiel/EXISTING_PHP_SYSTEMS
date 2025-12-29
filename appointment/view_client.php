<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_clients.php");
    exit();
}

$client_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch client details
$sql = "SELECT * FROM users WHERE id = $client_id AND user_type = 'client'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_clients.php");
    exit();
}

$client = mysqli_fetch_assoc($result);

// Fetch client's appointments
$appointments_sql = "SELECT appointments.*, services.name as service_name 
                     FROM appointments 
                     JOIN services ON appointments.service_id = services.id 
                     WHERE appointments.user_id = $client_id 
                     ORDER BY appointments.date DESC, appointments.time DESC";
$appointments_result = mysqli_query($conn, $appointments_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Client - Admin Dashboard</title>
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
        <h2>View Client</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Client Details</h5>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($client['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($client['phone']); ?></p>
                <p><strong>Registered:</strong> <?php echo date('F j, Y', strtotime($client['created_at'])); ?></p>
            </div>
            <div class="card-footer">
                <a href="edit_client.php?id=<?php echo $client_id; ?>" class="btn btn-primary">Edit Client</a>
                <a href="manage_clients.php" class="btn btn-secondary">Back to Clients</a>
            </div>
        </div>

        <h3>Client's Appointments</h3>
        <?php if (mysqli_num_rows($appointments_result) > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($appointment = mysqli_fetch_assoc($appointments_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appointment['service_name']); ?></td>
                            <td><?php echo $appointment['date']; ?></td>
                            <td><?php echo date('h:i A', strtotime($appointment['time'])); ?></td>
                            <td><?php echo ucfirst($appointment['status']); ?></td>
                            <td>
                                <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-info">View</a>
                                <a href="edit_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No appointments found for this client.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

