<?php
session_start();
require_once 'config.php';
require_once 'email_functions.php';
require_once 'functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Initialize variables
$success = null;
$error = null;
$booking = null;

// Fetch pending bookings
if (isset($_GET['booking_id'])) {
    $stmt = $conn->prepare("SELECT b.*, s.price, s.flight_number 
                           FROM bookings b 
                           JOIN schedules s ON b.schedule_id = s.schedule_id 
                           WHERE b.booking_id = ? AND b.user_id = ? AND b.payment_status = 'pending'");
    $stmt->execute([$_GET['booking_id'], $_SESSION['user_id']]);
    $booking = $stmt->fetch();

    // Add this new query to fetch ticket information
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE booking_id = ?");
    $stmt->execute([$_GET['booking_id']]);
    $ticket = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];
    
    try {
        // Verify booking exists and belongs to user
        $stmt = $conn->prepare("SELECT b.*, s.price 
                              FROM bookings b 
                              JOIN schedules s ON b.schedule_id = s.schedule_id 
                              WHERE b.booking_id = ? AND b.user_id = ? AND b.payment_status = 'pending'");
        $stmt->execute([$booking_id, $_SESSION['user_id']]);
        $bookingCheck = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$bookingCheck) {
            throw new Exception('Invalid booking or payment already processed');
        }
        
        // Validate payment amount
        if ($amount != $bookingCheck['price']) {
            throw new Exception('Invalid payment amount');
        }
        
        $conn->beginTransaction();
        
        // Update booking status
        $stmt = $conn->prepare("UPDATE bookings SET 
                               payment_status = 'paid',
                               status = 'confirmed'
                               WHERE booking_id = ? AND user_id = ?");
        if (!$stmt->execute([$booking_id, $_SESSION['user_id']])) {
            throw new Exception('Failed to update booking status');
        }

        // Insert payment record
        $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, status) 
                              VALUES (?, ?, ?, 'completed')");
        if (!$stmt->execute([$booking_id, $amount, $payment_method])) {
            throw new Exception('Failed to record payment');
        }

        // Update related ticket status
        $stmt = $conn->prepare("UPDATE tickets SET 
                              status = 'resolved'
                              WHERE booking_id = ?");
        if (!$stmt->execute([$booking_id])) {
            throw new Exception('Failed to update ticket status');
        }

        // Fetch complete booking details including schedule information
        $stmt = $conn->prepare("SELECT b.*, s.flight_number, s.location_from, s.location_to, s.price 
                              FROM bookings b 
                              JOIN schedules s ON b.schedule_id = s.schedule_id 
                              WHERE b.booking_id = ?");
        $stmt->execute([$booking_id]);
        $completeBookingDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        // Prepare the email data with all required fields
        $email_data = [
            'booking_id' => $booking_id,
            'flight_number' => $completeBookingDetails['flight_number'],
            'location_from' => $completeBookingDetails['location_from'],
            'location_to' => $completeBookingDetails['location_to'],
            'amount' => $amount,
            'payment_method' => $payment_method
        ];

        // Send confirmation email
        $stmt = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_email = $stmt->fetchColumn();

        sendPaymentConfirmation($user_email, $email_data);

        // After successful payment, update the ticket description
        if ($ticket) {
            $new_description = $ticket['description'] . "\n\nPayment Update:\n" .
                             "Payment Completed: " . date('Y-m-d H:i:s') . "\n" .
                             "Payment Method: " . $payment_method . "\n" .
                             "Amount Paid: ₱" . number_format($amount, 2);

            $stmt = $conn->prepare("UPDATE tickets SET 
                                  description = ?,
                                  status = 'resolved'
                                  WHERE booking_id = ?");
            $stmt->execute([$new_description, $booking_id]);

            // Debug logging
            $debug_stmt = $conn->prepare("
                SELECT t.*, b.payment_status, s.flight_number 
                FROM tickets t 
                JOIN bookings b ON t.booking_id = b.booking_id 
                JOIN schedules s ON b.schedule_id = s.schedule_id 
                WHERE t.booking_id = ?");
            $debug_stmt->execute([$booking_id]);
            $debug_result = $debug_stmt->fetch(PDO::FETCH_ASSOC);
            error_log("Payment Debug - Ticket Status: " . print_r($debug_result, true));
        } else {
            // Get schedule_id from booking for ticket creation
            $stmt = $conn->prepare("SELECT schedule_id FROM bookings WHERE booking_id = ?");
            $stmt->execute([$booking_id]);
            $schedule_id = $stmt->fetchColumn();
            
            error_log("Schedule ID for ticket: $schedule_id");
            
            if (!$schedule_id) {
                throw new Exception("Failed to get schedule information for ticket creation");
            }
            
            // Create ticket using the function from functions.php
            error_log("Attempting to create ticket with: booking_id=$booking_id, user_id=" . $_SESSION['user_id'] . ", schedule_id=$schedule_id");
            $ticket_id = createTicket($conn, $booking_id, $_SESSION['user_id'], $schedule_id);
            
            if (!$ticket_id) {
                error_log("Ticket creation failed - no ticket_id returned");
                throw new Exception("Failed to create ticket - check error logs for details");
            }
            
            error_log("Successfully created ticket with ID: $ticket_id");
            
            // Update ticket with payment information
            $payment_description = "Payment Information:\n" .
                                 "Payment Date: " . date('Y-m-d H:i:s') . "\n" .
                                 "Payment Method: " . $payment_method . "\n" .
                                 "Amount Paid: ₱" . number_format($amount, 2);
            
            $stmt = $conn->prepare("UPDATE tickets SET description = ? WHERE ticket_id = ?");
            if (!$stmt->execute([$payment_description, $ticket_id])) {
                throw new Exception("Failed to update ticket description");
            }
        }

        $conn->commit();
        $success = "Payment processed successfully!";
        header("Location: payment_success.php?booking_id=" . $booking_id);
        exit();
        
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Payment processing failed: " . $e->getMessage();
        error_log("Payment Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Process Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Payment Processing</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                            <div class="text-center mt-3">
                                <a href="my_bookings.php" class="btn btn-primary">View My Bookings</a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($booking)): ?>
                            <div class="booking-details mb-4">
                                <h4>Booking Details</h4>
                                <p>Flight Number: <?php echo htmlspecialchars($booking['flight_number']); ?></p>
                                <p>Amount to Pay: ₱<?php echo number_format($booking['price'], 2); ?></p>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                <input type="hidden" name="amount" value="<?php echo $booking['price']; ?>">
                                 
                                <div class="mb-3">
                                    <label>Payment Method</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="credit_card">Credit Card</option>
                                        <option value="gcash">GCash</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Card Number</label>
                                    <input type="text" class="form-control" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <input type="hidden" class="form-control" placeholder="MM/YY" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="hidden" class="form-control" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Process Payment</button>
                            </form>
                        <?php else: ?>
                            <p>No booking selected.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>