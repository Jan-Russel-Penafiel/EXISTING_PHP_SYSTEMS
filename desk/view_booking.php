<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: ' . ($_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'my_bookings.php'));
    exit();
}

// Fetch booking details with related information
$stmt = $conn->prepare("SELECT b.*, s.*, u.username, u.email 
                       FROM bookings b 
                       JOIN schedules s ON b.schedule_id = s.schedule_id 
                       JOIN users u ON b.user_id = u.user_id 
                       WHERE b.booking_id = ?");
$stmt->execute([$_GET['id']]);
$booking = $stmt->fetch();

// Check if booking exists and user has permission to view it
if (!$booking || ($_SESSION['role'] != 'admin' && $booking['user_id'] != $_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'my_bookings.php'));
    exit();
}

// Fetch related ticket
$stmt = $conn->prepare("SELECT * FROM tickets WHERE booking_id = ?");
$stmt->execute([$_GET['id']]);
$ticket = $stmt->fetch();

// Fetch payment details if exists
$stmt = $conn->prepare("SELECT * FROM payments WHERE booking_id = ?");
$stmt->execute([$_GET['id']]);
$payment = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand">Booking Details</a>
            <div class="navbar-nav ms-auto">
                <a href="<?php echo $_SESSION['role'] == 'client' ? 'client_dashboard.php' : 'my_booking.php'; ?>" 
                   class="nav-link">Back to Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Booking #<?php echo $booking['booking_id']; ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Flight Number:</strong>
                                <p><?php echo htmlspecialchars($booking['flight_number']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Booking Date:</strong>
                                <p><?php echo $booking['booking_date']; ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Departure:</strong>
                                <p><?php echo $booking['departure_date'] . ' ' . $booking['departure_time']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Arrival:</strong>
                                <p><?php echo $booking['arrival_date'] . ' ' . $booking['arrival_time']; ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Price:</strong>
                                <p>₱<?php echo number_format($booking['price'], 2); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <p><span class="badge bg-<?php 
                                    echo $booking['status'] == 'confirmed' ? 'success' : 
                                        ($booking['status'] == 'pending' ? 'warning' : 'danger'); 
                                ?>"><?php echo ucfirst($booking['status']); ?></span></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>From:</strong>
                                <p><?php echo htmlspecialchars($booking['location_from']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>To:</strong>
                                <p><?php echo htmlspecialchars($booking['location_to']); ?></p>
                            </div>
                        </div>

                        <?php if ($_SESSION['role'] == 'admin'): ?>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Booked By:</strong>
                                <p><?php echo htmlspecialchars($booking['username']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Email:</strong>
                                <p><?php echo htmlspecialchars($booking['email']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($payment): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Payment Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Payment Method:</strong>
                                <p><?php echo ucfirst($payment['payment_method']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Payment Date:</strong>
                                <p><?php echo $payment['payment_date']; ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Amount Paid:</strong>
                                <p>₱<?php echo number_format($payment['amount'], 2); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <p><span class="badge bg-success"><?php echo ucfirst($payment['status']); ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($ticket): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Related Ticket</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Ticket ID:</strong>
                                <p>#<?php echo $ticket['ticket_id']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <p><span class="badge bg-<?php 
                                    echo $ticket['status'] == 'resolved' ? 'success' : 
                                        ($ticket['status'] == 'open' ? 'danger' : 'warning'); 
                                ?>"><?php echo ucfirst($ticket['status']); ?></span></p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="view_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" 
                               class="btn btn-primary">View Ticket</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Actions</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($booking['payment_status'] == 'pending'): ?>
                            <a href="process_payment.php?booking_id=<?php echo $booking['booking_id']; ?>" 
                               class="btn btn-success btn-block mb-2 w-100">Process Payment</a>
                        <?php endif; ?>

                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a href="edit_booking.php?id=<?php echo $booking['booking_id']; ?>" 
                               class="btn btn-primary btn-block mb-2 w-100">Edit Booking</a>
                            <button class="btn btn-danger btn-block w-100" 
                                    onclick="if(confirm('Are you sure?')) window.location.href='cancel_booking.php?id=<?php echo $booking['booking_id']; ?>'">
                                Cancel Booking
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
