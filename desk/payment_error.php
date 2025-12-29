<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get error message if set
$error_message = $_SESSION['payment_error'] ?? 'An unexpected error occurred during payment processing.';
// Clear the error message from session
unset($_SESSION['payment_error']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .error-container {
            max-width: 600px;
            margin: 50px auto;
        }
        .error-icon {
            font-size: 48px;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-container">
            <div class="card">
                <div class="card-body text-center">
                    <div class="error-icon mb-4">
                        ❌
                    </div>
                    <h3 class="card-title text-danger">Payment Failed</h3>
                    <p class="card-text">
                        <?php echo htmlspecialchars($error_message); ?>
                    </p>
                    <hr>
                    <div class="mt-4">
                        <a href="my_bookings.php" class="btn btn-secondary me-2">View My Bookings</a>
                        <a href="client_dashboard.php" class="btn btn-primary">Return to Dashboard</a>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            If you continue to experience issues, please contact our support team.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>