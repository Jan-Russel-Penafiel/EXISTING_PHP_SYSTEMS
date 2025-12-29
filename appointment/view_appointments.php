<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'client') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Initialize filter variables
$service_filter = isset($_POST['service']) ? mysqli_real_escape_string($conn, $_POST['service']) : '';
$date_filter = isset($_POST['date']) ? mysqli_real_escape_string($conn, $_POST['date']) : '';
$status_filter = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

// Handle appointment cancellation
if (isset($_POST['cancel_appointment'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
    $cancel_sql = "UPDATE appointments SET status = 'cancelled' WHERE id = $appointment_id AND user_id = $user_id";
    if (mysqli_query($conn, $cancel_sql)) {
        $success = "Appointment cancelled successfully.";
    } else {
        $error = "Error cancelling appointment: " . mysqli_error($conn);
    }
}

// Handle appointment deletion
if (isset($_POST['delete_appointment'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
    $delete_sql = "DELETE FROM appointments WHERE id = $appointment_id AND user_id = $user_id";
    if (mysqli_query($conn, $delete_sql)) {
        $success = "Appointment deleted successfully.";
    } else {
        $error = "Error deleting appointment: " . mysqli_error($conn);
    }
}

// Base SQL query with optional filters
$sql = "SELECT appointments.*, services.name as service_name, services.price, services.duration 
        FROM appointments 
        JOIN services ON appointments.service_id = services.id 
        WHERE appointments.user_id = $user_id";

// Apply filters if they exist
if ($service_filter) {
    $sql .= " AND services.name LIKE '%$service_filter%'";
}
if ($date_filter) {
    $sql .= " AND appointments.date = '$date_filter'";
}
if ($status_filter) {
    $sql .= " AND appointments.status = '$status_filter'";
}

$sql .= " ORDER BY appointments.date DESC, appointments.time DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments - Online Appointment and Scheduling System</title>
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
                        <a class="nav-link active" href="view_appointments.php">View Appointments</a>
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
        <h2>My Appointments</h2>
        
        <!-- Search and filter form -->
        <form method="POST" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <label for="service" class="form-label">Service Name</label>
                    <input type="text" class="form-control" id="service" name="service" value="<?php echo htmlspecialchars($service_filter); ?>">
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Select Status</option>
                        <option value="pending" <?php if ($status_filter == 'pending') echo 'selected'; ?>>Pending</option>
                        <option value="confirmed" <?php if ($status_filter == 'confirmed') echo 'selected'; ?>>Confirmed</option>
                        <option value="cancelled" <?php if ($status_filter == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary mt-4">Search</button>
                </div>
            </div>
        </form>

        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Duration</th> <!-- Added Duration Column -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo date('h:i A', strtotime($row['time'])); ?></td>
                            <td><?php echo ucfirst($row['status']); ?></td>
                            <td>₱<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['duration']) . ' minutes'; ?></td> <!-- Display Duration -->
                            <td>
                                <a href="appointment_details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">View Details</a>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <form action="" method="post" class="d-inline">
                                        <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="cancel_appointment" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel</button>
                                    </form>
                                <?php endif; ?>
                               
                                <?php if (!$row['paid'] && $row['status'] != 'cancelled'): ?>
                                    <a href="payment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Pay Now</a>
                                <?php endif; ?>
                                <form action="" method="post" class="d-inline">
                                    <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete_appointment" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have no appointments scheduled.</p>
        <?php endif; ?>

        <div class="mt-4">
            <a href="booking.php" class="btn btn-primary">Book New Appointment</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
