<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_appointments.php");
    exit();
}

$appointment_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch appointment details
$sql = "SELECT appointments.*, users.name as client_name, users.email as client_email, services.name as service_name, services.price 
        FROM appointments 
        JOIN users ON appointments.user_id = users.id 
        JOIN services ON appointments.service_id = services.id 
        WHERE appointments.id = $appointment_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_appointments.php");
    exit();
}

$appointment = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointment - Admin Dashboard</title>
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
        <h2>View Appointment</h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Appointment Details</h5>
                <p><strong>Client:</strong> <?php echo htmlspecialchars($appointment['client_name']); ?> (<?php echo htmlspecialchars($appointment['client_email']); ?>)</p>
                <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                <p><strong>Date:</strong> <?php echo $appointment['date']; ?></p>
                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['time'])); ?></p>
                <p><strong>Status:</strong> <?php echo ucfirst($appointment['status']); ?></p>
                <p><strong>Price:</strong> ₱<?php echo number_format($appointment['price'], 2); ?></p>
                <p><strong>Payment Status:</strong> <?php echo $appointment['paid'] ? 'Paid' : 'Unpaid'; ?></p>
            </div>
            <div class="card-footer">
                <a href="edit_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-primary">Edit Appointment</a>
                <a href="manage_appointments.php" class="btn btn-secondary">Back to Appointments</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

