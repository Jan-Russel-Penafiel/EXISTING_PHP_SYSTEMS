<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['appointment_id'])) {
    header('Location: ../index.php');
    exit();
}

$conn = connectDB();
$appointment_id = mysqli_real_escape_string($conn, $_GET['appointment_id']);

// Get appointment details
$query = "SELECT a.*, s.name as service_name, s.price 
          FROM appointments a 
          JOIN services s ON a.service_id = s.id 
          WHERE a.id = ? AND a.client_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $appointment_id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$appointment = mysqli_fetch_assoc($result);

if (!$appointment) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process payment (in a real system, integrate with payment gateway)
    $payment_query = "INSERT INTO payments (appointment_id, amount, payment_status) 
                     VALUES (?, ?, 'completed')";
    $stmt = mysqli_prepare($conn, $payment_query);
    mysqli_stmt_bind_param($stmt, "id", $appointment_id, $appointment['price']);
    
    if (mysqli_stmt_execute($stmt)) {
        // Update appointment status
        $update_query = "UPDATE appointments SET status = 'confirmed' WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $appointment_id);
        mysqli_stmt_execute($stmt);
        
        header('Location: confirmation.php?appointment_id=' . $appointment_id);
        exit();
    }
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Payment Details</h4>
                </div>
                <div class="card-body">
                    <h5>Appointment Summary</h5>
                    <p>Service: <?php echo $appointment['service_name']; ?></p>
                    <p>Date: <?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></p>
                    <p>Time: <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                    <p>Amount: $<?php echo number_format($appointment['price'], 2); ?></p>
                    
                    <form method="POST" class="mt-4">
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="card_number" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col">
                                <label for="expiry" class="form-label">Expiry Date</label>
                                <input type="text" class="form-control" id="expiry" placeholder="MM/YY" required>
                            </div>
                            <div class="col">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="cvv" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Process Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>