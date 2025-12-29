<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header('Location: login_client.php');
    exit();
}

// Fetch user's bookings
$stmt = $conn->prepare("SELECT b.*, s.flight_number, s.location_from, s.location_to, 
                        s.departure_date, s.departure_time, s.price 
                        FROM bookings b 
                        JOIN schedules s ON b.schedule_id = s.schedule_id 
                        WHERE b.user_id = ? 
                        ORDER BY b.booking_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="client_dashboard.php">Client Dashboard</a>
        <div class="navbar-nav ms-auto">
            <a href="book_flight.php" class="nav-link">Book Flight</a>
            <a href="my_bookings.php" class="nav-link">My Bookings</a>
            <a href="profile.php" class="nav-link">Profile</a>
            <a href="logout_client.php" class="nav-link">Logout</a>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php 
        echo $_SESSION['success'];
        unset($_SESSION['success']);
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?php 
        echo $_SESSION['error'];
        unset($_SESSION['error']);
        ?>
    </div>
<?php endif; ?>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>My Flight Bookings</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Flight Number</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Departure</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['booking_id']; ?></td>
                            <td><?php echo $booking['flight_number']; ?></td>
                            <td><?php echo htmlspecialchars($booking['location_from']); ?></td>
                            <td><?php echo htmlspecialchars($booking['location_to']); ?></td>
                            <td><?php echo $booking['departure_date'] . ' ' . $booking['departure_time']; ?></td>
                            <td>₱<?php echo number_format($booking['price'], 2); ?></td>
                            <td><?php echo $booking['status']; ?></td>
                            <td><?php echo $booking['payment_status']; ?></td>
                            <td>
                                <?php if ($booking['payment_status'] == 'pending'): ?>
                                    <a href="process_payment.php?booking_id=<?php echo $booking['booking_id']; ?>" 
                                       class="btn btn-primary btn-sm">Pay Now</a>
                                <?php endif; ?>
                                <a href="view_booking.php?id=<?php echo $booking['booking_id']; ?>" 
                                   class="btn btn-info btn-sm">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>