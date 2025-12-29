<?php
session_start();
require_once 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug database connection and tables
try {
    // Show tickets table structure
    $table_info = $conn->query("SHOW CREATE TABLE tickets");
    $table_def = $table_info->fetch(PDO::FETCH_ASSOC);
    error_log("Tickets table structure: " . print_r($table_def, true));

    // Check tickets table
    $debug_tickets = $conn->query("SELECT COUNT(*) FROM tickets")->fetchColumn();
    error_log("Total tickets in database: " . $debug_tickets);
    
    // Check user's tickets
    $debug_stmt = $conn->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ?");
    $debug_stmt->execute([$_SESSION['user_id']]);
    $user_tickets = $debug_stmt->fetchColumn();
    error_log("User {$_SESSION['user_id']} has {$user_tickets} tickets");
    
    // Check related tables
    $debug_bookings = $conn->prepare("
        SELECT COUNT(*) FROM bookings 
        WHERE user_id = ? AND payment_status = 'paid'
    ");
    $debug_bookings->execute([$_SESSION['user_id']]);
    $paid_bookings = $debug_bookings->fetchColumn();
    error_log("User has {$paid_bookings} paid bookings");
    
} catch (PDOException $e) {
    error_log("Database Debug Error: " . $e->getMessage());
}

// Check if user is logged in and is a client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header('Location: login_client.php');
    exit();
}

// Main query for tickets with more detailed information
$stmt = $conn->prepare("
    SELECT 
        t.*,
        b.payment_status,
        b.status as booking_status,
        s.flight_number,
        s.location_from,
        s.location_to,
        s.departure_date,
        s.departure_time,
        s.arrival_date,
        s.arrival_time,
        s.price,
        COALESCE(p.payment_method, 'Not paid') as payment_method,
        COALESCE(p.amount, 0) as paid_amount
    FROM tickets t
    LEFT JOIN bookings b ON t.booking_id = b.booking_id
    LEFT JOIN schedules s ON b.schedule_id = s.schedule_id
    LEFT JOIN payments p ON b.booking_id = p.booking_id
    WHERE t.user_id = ?
    ORDER BY t.created_at DESC
");

try {
    $stmt->execute([$_SESSION['user_id']]);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Tickets Query Error: " . $e->getMessage());
    $tickets = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard - Cebu Pacific Help Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ticket-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .ticket-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }
        .flight-info {
            padding: 20px;
            border-bottom: 1px dashed #ddd;
        }
        .payment-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="client_dashboard.php">Client Dashboard</a>
        <div class="navbar-nav ms-auto">
            <a href="book_flight.php" class="nav-link">Book Flight</a>
            <a href="my_bookings.php" class="nav-link">My Bookings</a>
            <a href="profile1.php" class="nav-link">Profile</a>
            <a href="logout_client.php" class="nav-link">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">My Flight Tickets</h3>
    
    <!-- Debug information visible to users -->
    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">
            <h5>Debug Information:</h5>
            <ul>
                <li>User ID: <?php echo $_SESSION['user_id']; ?></li>
                <li>Total Tickets in System: <?php echo $debug_tickets; ?></li>
                <li>Your Tickets: <?php echo $user_tickets; ?></li>
                <li>Your Paid Bookings: <?php echo $paid_bookings; ?></li>
            </ul>
            <p>No tickets found. <a href="book_flight.php" class="alert-link">Book a flight</a> to get started!</p>
        </div>
    <?php else: ?>
        <div class="alert alert-info mb-4">
            Found <?php echo count($tickets); ?> ticket(s) for your account.
        </div>
    <?php endif; ?>
    
    <div class="row">
        <?php foreach ($tickets as $ticket): ?>
            <div class="col-md-6">
                <div class="ticket-card">
                    <div class="ticket-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Ticket #<?php echo htmlspecialchars($ticket['flight_number']); ?></h5>
                            <span class="badge bg-<?php 
                                echo match($ticket['payment_status']) {
                                    'paid' => 'success',
                                    'pending' => 'warning',
                                    'cancelled' => 'danger',
                                    default => 'secondary'
                                };
                            ?>">
                                <?php echo ucfirst($ticket['payment_status'] ?? 'Unknown'); ?>
                            </span>
                        </div>
                        <small class="text-muted">Flight <?php echo htmlspecialchars($ticket['flight_number']); ?></small>
                    </div>

                    <div class="flight-info">
                        <div class="row">
                            <div class="col-6">
                                <h6>Departure</h6>
                                <p>
                                    <strong><?php echo htmlspecialchars($ticket['location_from']); ?></strong><br>
                                    <?php 
                                    if ($ticket['departure_date'] && $ticket['departure_time']) {
                                        echo date('F j, Y', strtotime($ticket['departure_date'])) . '<br>';
                                        echo date('g:i A', strtotime($ticket['departure_time']));
                                    }
                                    ?>
                                </p>
                            </div>
                            <div class="col-6">
                                <h6>Arrival</h6>
                                <p>
                                    <strong><?php echo htmlspecialchars($ticket['location_to']); ?></strong><br>
                                    <?php 
                                    if ($ticket['arrival_date'] && $ticket['arrival_time']) {
                                        echo date('F j, Y', strtotime($ticket['arrival_date'])) . '<br>';
                                        echo date('g:i A', strtotime($ticket['arrival_time']));
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="payment-info">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <p class="mb-1">
                                    <strong>Price:</strong> ₱<?php echo number_format($ticket['price'], 2); ?>
                                </p>
                                <?php if ($ticket['payment_method'] !== 'Not paid'): ?>
                                    <p class="mb-1">
                                        <strong>Paid via:</strong> <?php echo ucfirst($ticket['payment_method']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="view_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" 
                                   class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
