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

// Fetch all services
$services_sql = "SELECT * FROM services";
$services_result = mysqli_query($conn, $services_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $paid = isset($_POST['paid']) ? 1 : 0;

    $update_sql = "UPDATE appointments SET 
                   service_id = $service_id, 
                   date = '$date', 
                   time = '$time', 
                   status = '$status', 
                   paid = $paid 
                   WHERE id = $appointment_id";

    if (mysqli_query($conn, $update_sql)) {
        $success = "Appointment updated successfully.";
        // Refresh appointment data
        $result = mysqli_query($conn, $sql);
        $appointment = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating appointment: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - Admin Dashboard</title>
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
        <h2>Edit Appointment</h2>
        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>
        <form action="" method="post">
            <div class="mb-3">
                <label for="client_name" class="form-label">Client</label>
                <input type="text" class="form-control" id="client_name" value="<?php echo htmlspecialchars($appointment['client_name']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="service_id" class="form-label">Service</label>
                <select class="form-select" id="service_id" name="service_id" required>
                    <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                        <option value="<?php echo $service['id']; ?>" <?php echo ($service['id'] == $appointment['service_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($service['name']); ?> - $<?php echo number_format($service['price'], 2); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?php echo $appointment['date']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">Time</label>
                <input type="time" class="form-control" id="time" name="time" value="<?php echo $appointment['time']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" <?php echo ($appointment['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo ($appointment['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="cancelled" <?php echo ($appointment['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="paid" name="paid" <?php echo $appointment['paid'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="paid">Paid</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Appointment</button>
            <a href="view_appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

