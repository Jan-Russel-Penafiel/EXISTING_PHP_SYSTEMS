<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get loan ID from URL
$loan_id = $_GET['id'] ?? 0;

// Fetch loan details with customer and loan officer information
$stmt = $conn->prepare("SELECT l.*, c.full_name as customer_name, c.customer_id,
                       u.username as officer_name 
                       FROM loans l 
                       JOIN customers c ON l.customer_id = c.customer_id
                       LEFT JOIN users u ON c.assigned_officer_id = u.user_id 
                       WHERE l.loan_id = ?");
$stmt->execute([$loan_id]);
$loan = $stmt->fetch();

// Check if loan exists and user has permission to view
if (!$loan || ($_SESSION['role'] != 'administrator' && 
    $loan['assigned_officer_id'] != $_SESSION['user_id'])) {
    header('Location: customers.php');
    exit();
}

// Fetch payments for this loan
$stmt = $conn->prepare("SELECT * FROM payments WHERE loan_id = ? ORDER BY payment_date DESC");
$stmt->execute([$loan_id]);
$payments = $stmt->fetchAll();

// Calculate total paid and remaining amount
$total_paid = 0;
foreach ($payments as $payment) {
    $total_paid += $payment['amount'];
}
$remaining_amount = $loan['amount'] - $total_paid;
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Loan - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <div class="content-header">
                <h1>Loan Details</h1>
                <div class="actions">
                    <?php if ($loan['status'] == 'approved' && $remaining_amount > 0): ?>
                        <a href="record_payment.php?loan_id=<?php echo $loan_id; ?>" class="button">Record Payment</a>
                    <?php endif; ?>
                    <a href="view_customer.php?id=<?php echo $loan['customer_id']; ?>" class="button secondary">Back to Customer</a>
                </div>
            </div>
            
            <div class="loan-details">
                <div class="detail-section">
                    <h2>Loan Information</h2>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Loan ID:</label>
                            <span><?php echo $loan['loan_id']; ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Customer:</label>
                            <span><?php echo htmlspecialchars($loan['customer_name']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Amount:</label>
                            <span>$<?php echo number_format($loan['amount'], 2); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Purpose:</label>
                            <span><?php echo htmlspecialchars($loan['purpose']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Status:</label>
                            <span class="status-badge <?php echo $loan['status']; ?>">
                                <?php echo ucfirst($loan['status']); ?>
                            </span>
                        </div>
                        <div class="detail-item">
                            <label>Created Date:</label>
                            <span><?php echo date('Y-m-d', strtotime($loan['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h2>Payment Summary</h2>
                    <div class="stats-container">
                        <div class="stat-box">
                            <h3>Total Amount</h3>
                            <p>$<?php echo number_format($loan['amount'], 2); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3>Total Paid</h3>
                            <p>$<?php echo number_format($total_paid, 2); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3>Remaining Amount</h3>
                            <p>$<?php echo number_format($remaining_amount, 2); ?></p>
                        </div>
                    </div>
                </div>
                
              
            </div>
        </main>
    </div>
</body>
</html>