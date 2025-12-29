<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Validate loan_id parameter
if (!isset($_GET['loan_id']) || !is_numeric($_GET['loan_id'])) {
    header('Location: payments.php');
    exit();
}

$loan_id = $_GET['loan_id'];

// Fetch loan details and customer information
try {
    $stmt = $conn->prepare("SELECT l.*, c.full_name as customer_name,
                           COALESCE((SELECT SUM(amount) FROM payments WHERE loan_id = l.loan_id), 0) as paid_amount
                           FROM loans l 
                           JOIN customers c ON l.customer_id = c.customer_id 
                           WHERE l.loan_id = ?");
    $stmt->execute([$loan_id]);
    $loan = $stmt->fetch();

    // Check if loan exists and user has permission to view it
    if (!$loan || ($_SESSION['role'] != 'administrator' && $loan['assigned_officer_id'] != $_SESSION['user_id'])) {
        header('Location: payments.php');
        exit();
    }

    // Fetch payment history
    $stmt = $conn->prepare("SELECT * FROM payments 
                           WHERE loan_id = ? 
                           ORDER BY payment_date DESC");
    $stmt->execute([$loan_id]);
    $payments = $stmt->fetchAll();

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment History - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Payment History</h1>
            
            <div class="loan-details">
                <h2>Loan Information</h2>
                <div class="info-grid">
                    <div>
                        <strong>Loan ID:</strong> #<?php echo $loan['loan_id']; ?>
                    </div>
                    <div>
                        <strong>Customer:</strong> <?php echo htmlspecialchars($loan['customer_name']); ?>
                    </div>
                    <div>
                        <strong>Total Amount:</strong> $<?php echo number_format($loan['amount'], 2); ?>
                    </div>
                    <div>
                        <strong>Paid Amount:</strong> $<?php echo number_format($loan['paid_amount'], 2); ?>
                    </div>
                    <div>
                        <strong>Remaining:</strong> $<?php echo number_format($loan['amount'] - $loan['paid_amount'], 2); ?>
                    </div>
                </div>
            </div>

            <div class="payment-history">
                <h2>Payment Records</h2>
                <?php if (empty($payments)): ?>
                    <p>No payments recorded yet.</p>
                <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo $payment['payment_id']; ?></td>
                                <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                <td><span class="status-<?php echo strtolower($payment['status']); ?>">
                                    <?php echo ucfirst($payment['status']); ?>
                                </span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <div class="actions">
                <a href="payments.php" class="button">Back to Payments</a>
            </div>
        </main>
    </div>
</body>
</html> 