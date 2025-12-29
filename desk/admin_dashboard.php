<?php
session_start();
require_once 'config.php';

// Handle delete ticket action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $delete_stmt = $conn->prepare("DELETE FROM tickets WHERE ticket_id = ?");
    $delete_stmt->execute([$delete_id]);
    header('Location: admin_dashboard.php');
    exit();
}

// Handle delete booking action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $delete_booking_id = $_POST['delete_booking_id'];
    try {
        $conn->beginTransaction();
        
        // First, delete associated payments
        $delete_payments_stmt = $conn->prepare("DELETE FROM payments WHERE booking_id = ?");
        $delete_payments_stmt->execute([$delete_booking_id]);
        
        // Then, delete the booking
        $delete_booking_stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = ?");
        $delete_booking_stmt->execute([$delete_booking_id]);
        
        $conn->commit();
        header('Location: admin_dashboard.php');
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Delete booking error: " . $e->getMessage());
        $_SESSION['error'] = "Unable to delete booking. Please try again.";
    }
}

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch tickets
$stmt = $conn->query("SELECT t.*, u.username FROM tickets t 
                      JOIN users u ON t.user_id = u.user_id 
                      ORDER BY t.created_at DESC");
$tickets = $stmt->fetchAll();

$recent_bookings = $conn->query("SELECT b.*, u.username, s.flight_number 
                                FROM bookings b 
                                JOIN users u ON b.user_id = u.user_id 
                                JOIN schedules s ON b.schedule_id = s.schedule_id 
                                ORDER BY b.booking_date DESC LIMIT 5")->fetchAll();

$stats = [
    'total_tickets' => $conn->query("SELECT COUNT(*) FROM tickets")->fetchColumn(),
    'open_tickets' => $conn->query("SELECT COUNT(*) FROM tickets WHERE status = 'open'")->fetchColumn(),
    'total_bookings' => $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending_payments' => $conn->query("SELECT COUNT(*) FROM bookings WHERE payment_status = 'pending'")->fetchColumn()
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Cebu Pacific Help Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
        <div class="navbar-nav ms-auto">
            <a href="manage_schedules.php" class="nav-link">Manage Schedules</a>
            <a href="manage_users.php" class="nav-link">Manage Users</a>
            <a href="profile.php" class="nav-link">Profile</a>
            <a href="logout.php" class="nav-link">Logout</a>
        </div>
    </div>
</nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-12">
                <h3>Ticket Management</h3>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                           
                            <th>Status</th>
                            
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo $ticket['username']; ?></td>
                            <td><?php echo $ticket['status']; ?></td>
                            <td><?php echo $ticket['created_at']; ?></td>
                            <td>
                                <a href="view_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" 
                                   class="btn btn-sm btn-primary">View</a>
                                <a href="edit_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="admin_dashboard.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $ticket['ticket_id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h4>Search Bookings</h4>
            </div>
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-md-2">
                        <label>From</label>
                        <select name="from" class="form-control">
                            <option value="">All Origins</option>
                            <option value="Manila">Manila</option>
                            <option value="Cebu">Cebu</option>
                            <option value="Davao">Davao</option>
                            <option value="Iloilo">Iloilo</option>
                            <option value="Bacolod">Bacolod</option>
                            <option value="Tacloban">Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>To</label>
                        <select name="to" class="form-control">
                            <option value="">All Destinations</option>
                            <option value="Manila">Manila</option>
                            <option value="Cebu">Cebu</option>
                            <option value="Davao">Davao</option>
                            <option value="Iloilo">Iloilo</option>
                            <option value="Bacolod">Bacolod</option>
                            <option value="Tacloban">Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <option value="">All</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Recent Bookings</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>User</th>
                            <th>Flight</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Departure</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Build the WHERE clause based on search parameters
                        $where = [];
                        $params = [];

                        if (!empty($_GET['from'])) {
                            $where[] = "s.location_from = ?";
                            $params[] = $_GET['from'];
                        }
                        if (!empty($_GET['to'])) {
                            $where[] = "s.location_to = ?";
                            $params[] = $_GET['to'];
                        }
                        if (!empty($_GET['date'])) {
                            $where[] = "s.departure_date = ?";
                            $params[] = $_GET['date'];
                        }
                        if (!empty($_GET['status'])) {
                            $where[] = "b.status = ?";
                            $params[] = $_GET['status'];
                        }
                        if (!empty($_GET['payment_status'])) {
                            $where[] = "b.payment_status = ?";
                            $params[] = $_GET['payment_status'];
                        }

                        $where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

                        $stmt = $conn->prepare("SELECT b.*, s.flight_number, s.location_from, s.location_to, 
                                                     s.departure_date, s.departure_time, s.price, u.username 
                                              FROM bookings b 
                                              JOIN schedules s ON b.schedule_id = s.schedule_id 
                                              JOIN users u ON b.user_id = u.user_id 
                                              $where_clause 
                                              ORDER BY b.booking_date DESC");
                        $stmt->execute($params);
                        $bookings = $stmt->fetchAll();

                        foreach ($bookings as $booking):
                        ?>
                        <tr>
                            <td><?php echo $booking['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['username']); ?></td>
                            <td><?php echo $booking['flight_number']; ?></td>
                            <td><?php echo htmlspecialchars($booking['location_from']); ?></td>
                            <td><?php echo htmlspecialchars($booking['location_to']); ?></td>
                            <td><?php echo $booking['departure_date'] . ' ' . $booking['departure_time']; ?></td>
                            <td>₱<?php echo number_format($booking['price'], 2); ?></td>
                            <td><?php echo ucfirst($booking['status']); ?></td>
                            <td><?php echo ucfirst($booking['payment_status']); ?></td>
                            <td>
                                <a href="view_booking1.php?id=<?php echo $booking['booking_id']; ?>" 
                                   class="btn btn-info btn-sm">View</a>
                                <a href="edit_booking.php?id=<?php echo $booking['booking_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="admin_dashboard.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                    <input type="hidden" name="delete_booking_id" value="<?php echo $booking['booking_id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function updateBookingStatuses() {
        fetch('get_booking_updates.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(booking => {
                    document.getElementById('booking-status-' + booking.booking_id).textContent = booking.status;
                    document.getElementById('payment-status-' + booking.booking_id).textContent = booking.payment_status;
                });
            });
    }

    // Update every minute
    setInterval(updateBookingStatuses, 60000);
    </script>
</body>
</html>
