<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'client') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: view_appointments.php");
    exit();
}

$appointment_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch appointment details
$sql = "SELECT appointments.*, services.name as service_name, services.description as service_description, services.price 
        FROM appointments 
        JOIN services ON appointments.service_id = services.id 
        WHERE appointments.id = $appointment_id AND appointments.user_id = $user_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: view_appointments.php");
    exit();
}

$appointment = mysqli_fetch_assoc($result);

// Handle appointment cancellation
if (isset($_POST['cancel_appointment'])) {
    $cancel_sql = "UPDATE appointments SET status = 'cancelled' WHERE id = $appointment_id AND user_id = $user_id";
    if (mysqli_query($conn, $cancel_sql)) {
        $success = "Appointment cancelled successfully.";
        $appointment['status'] = 'cancelled';
    } else {
        $error = "Error cancelling appointment: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="client_dashboard.php">Client Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Book Appointment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_appointments.php">View Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">My Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Appointment Details</h2>
        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($appointment['service_name']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($appointment['service_description']); ?></p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Date:</strong> <?php echo $appointment['date']; ?></li>
                    <li class="list-group-item"><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['time'])); ?></li>
                    <li class="list-group-item"><strong>Status:</strong> <?php echo ucfirst($appointment['status']); ?></li>
                    <li class="list-group-item"><strong>Price:</strong> ₱<?php echo number_format($appointment['price'], 2); ?></li>
                    <li class="list-group-item"><strong>Payment Status:</strong> <?php echo $appointment['paid'] ? 'Paid' : 'Unpaid'; ?></li>
                </ul>
            </div>
            <div class="card-footer">
                <?php if ($appointment['status'] == 'pending'): ?>
                    <form action="" method="post" class="d-inline">
                        <button type="submit" name="cancel_appointment" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel Appointment</button>
                    </form>
                    <a href="reschedule.php?id=<?php echo $appointment_id; ?>" class="btn btn-warning">Reschedule</a>
                <?php endif; ?>
                <?php if (!$appointment['paid'] && $appointment['status'] != 'cancelled'): ?>
                    <a href="payment.php?id=<?php echo $appointment_id; ?>" class="btn btn-primary">Pay Now</a>
                <?php endif; ?>
            </div>
        </div>

        <a href="view_appointments.php" class="btn btn-secondary mt-3">Back to Appointments</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

