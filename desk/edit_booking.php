<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch booking details
if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT b.*, u.username, s.flight_number, s.location_from, s.location_to, s.departure_date, s.price 
                            FROM bookings b 
                            JOIN users u ON b.user_id = u.user_id 
                            JOIN schedules s ON b.schedule_id = s.schedule_id 
                            WHERE b.booking_id = ?");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $_SESSION['error'] = "Booking not found.";
        header('Location: admin_dashboard.php');
        exit();
    }
} else {
    $_SESSION['error'] = "No booking ID provided.";
    header('Location: admin_dashboard.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $update_stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    
    if ($update_stmt->execute([$status, $booking_id])) {
        $_SESSION['success'] = "Booking updated successfully.";
        header('Location: admin_dashboard.php');
        exit();
    } else {
        $_SESSION['error'] = "Failed to update booking.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking - Cebu Pacific Help Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Edit Booking</h3>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Flight Number</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($booking['flight_number']); ?>" >
        </div>
        <div class="mb-3">
            <label>From</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($booking['location_from']); ?>" >
        </div>
        <div class="mb-3">
            <label>To</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($booking['location_to']); ?>" >
        </div>
        <div class="mb-3">
            <label>Departure Date</label>
            <input type="date" class="form-control" value="<?php echo htmlspecialchars($booking['departure_date']); ?>" >
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" class="form-control" value="<?php echo htmlspecialchars($booking['price']); ?>" >
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Booking</button>
    </form>
</div>
</body>
</html>