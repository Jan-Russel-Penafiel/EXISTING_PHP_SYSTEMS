<?php
// payment_success.php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config.php';

// Validate ticket_id parameter
if (!isset($_GET['ticket_id']) || !is_numeric($_GET['ticket_id'])) {
    header('Location: client_dashboard.php');
    exit();
}

try {
    $stmt = $conn->prepare("
        SELECT 
            t.ticket_number,
            t.created_at,
            s.flight_number,
            s.location_from,
            s.location_to,
            s.departure_date,
            s.departure_time
        FROM tickets t
        JOIN schedules s ON t.schedule_id = s.schedule_id
        WHERE t.ticket_id = ? AND t.user_id = ?
    ");

    $stmt->execute([(int)$_GET['ticket_id'], $_SESSION['user_id']]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if ticket exists and belongs to user
    if (!$ticket) {
        header('Location: client_dashboard.php');
        exit();
    }
} catch (PDOException $e) {
    // Log error and show user-friendly message
    error_log("Database error: " . $e->getMessage());
    header('Location: error.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success">
            <h4>Payment Successful!</h4>
            <p>Your ticket has been generated successfully.</p>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h5>Ticket Details</h5>
                    <p>Ticket Number: <?php echo htmlspecialchars($ticket['ticket_number'] ?? ''); ?></p>
                    <p>Flight: <?php echo htmlspecialchars($ticket['flight_number'] ?? ''); ?></p>
                    <p>From: <?php echo htmlspecialchars($ticket['location_from'] ?? ''); ?></p>
                    <p>To: <?php echo htmlspecialchars($ticket['location_to'] ?? ''); ?></p>
                    <p>Departure: <?php 
                        if (isset($ticket['departure_date']) && isset($ticket['departure_time'])) {
                            echo htmlspecialchars(date('F j, Y g:i A', strtotime($ticket['departure_date'] . ' ' . $ticket['departure_time'])));
                        }
                    ?></p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="client_dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                <a href="view_ticket.php?id=<?php echo htmlspecialchars((int)$_GET['ticket_id']); ?>" class="btn btn-secondary">View Ticket</a>
            </div>
        </div>
    </div>
</body>
</html>
