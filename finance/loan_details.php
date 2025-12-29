<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Validate loan ID
$loan_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$loan_id) {
    header('Location: loan_application.php');
    exit();
}

// Fetch loan details with customer information
$loan_stmt = $conn->prepare("
    SELECT 
        l.*,
        c.full_name,
        c.email,
        c.phone,
        COALESCE((SELECT SUM(amount) FROM payments WHERE loan_id = l.loan_id), 0) as paid_amount,
        CASE 
            WHEN l.status = 'pending' THEN 'Pending Approval'
            WHEN l.status = 'approved' THEN 'Approved'
            WHEN l.status = 'disbursed' THEN 'Active'
            WHEN l.status = 'completed' THEN 'Completed'
            WHEN l.status = 'rejected' THEN 'Rejected'
            ELSE 'Unknown'
        END as status_label
    FROM loans l 
    JOIN customers c ON l.customer_id = c.customer_id 
    WHERE l.loan_id = ?
");
$loan_stmt->execute([$loan_id]);
$loan = $loan_stmt->fetch();

if (!$loan) {
    header('Location: loan_application.php');
    exit();
}

// Fetch payment history
$payments_stmt = $conn->prepare("
    SELECT * FROM payments 
    WHERE loan_id = ? 
    ORDER BY payment_date DESC
");
$payments_stmt->execute([$loan_id]);
$payments = $payments_stmt->fetchAll();

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $allowed_status_changes = [
        'approve' => 'approved',
        'reject' => 'rejected',
        'disburse' => 'disbursed'
    ];
    
    $action = $_POST['action'];
    if (isset($allowed_status_changes[$action])) {
        try {
            $stmt = $conn->prepare("UPDATE loans SET status = ? WHERE loan_id = ?");
            $stmt->execute([$allowed_status_changes[$action], $loan_id]);
            
            header("Location: loan_details.php?id=$loan_id&success=1");
            exit();
        } catch(PDOException $e) {
            $error = "Error updating loan status: " . htmlspecialchars($e->getMessage());
        }
    }
}

// Handle payment recording
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['payment_amount'])) {
    $payment_amount = filter_input(INPUT_POST, 'payment_amount', FILTER_VALIDATE_FLOAT);
    if ($payment_amount && $payment_amount > 0) {
        try {
            $stmt = $conn->prepare("
                INSERT INTO payments (loan_id, amount, payment_date) 
                VALUES (?, ?, NOW())
            ");
            $stmt->execute([$loan_id, $payment_amount]);
            
            // Check if loan is fully paid
            $total_paid = $loan['paid_amount'] + $payment_amount;
            if ($total_paid >= $loan['amount']) {
                $stmt = $conn->prepare("UPDATE loans SET status = 'completed' WHERE loan_id = ?");
                $stmt->execute([$loan_id]);
            }
            
            header("Location: loan_details.php?id=$loan_id&success=1");
            exit();
        } catch(PDOException $e) {
            $error = "Error recording payment: " . htmlspecialchars($e->getMessage());
        }
    } else {
        $error = "Invalid payment amount";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Details - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Loan Details</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <p class="success">Operation completed successfully!</p>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            
            <div class="loan-details">
                <div class="detail-section">
                    <h2>Customer Information</h2>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($loan['full_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($loan['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($loan['phone']); ?></p>
                </div>
                
                <div class="detail-section">
                    <h2>Loan Information</h2>
                    <p><strong>Amount:</strong> $<?php echo number_format($loan['amount'], 2); ?></p>
                    <p><strong>Interest Rate:</strong> <?php echo number_format($loan['interest_rate'], 2); ?>%</p>
                    <p><strong>Term:</strong> <?php echo htmlspecialchars($loan['term_months']); ?> months</p>
                    <p><strong>Purpose:</strong> <?php echo htmlspecialchars($loan['purpose']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $loan['status']; ?>">
                            <?php echo $loan['status_label']; ?>
                        </span>
                    </p>
                    <p><strong>Applied Date:</strong> <?php echo date('M d, Y', strtotime($loan['created_at'])); ?></p>
                </div>
                
                <div class="detail-section">
                    <h2>Payment Summary</h2>
                    <p><strong>Total Amount:</strong> $<?php echo number_format($loan['amount'], 2); ?></p>
                    <p><strong>Paid Amount:</strong> $<?php echo number_format($loan['paid_amount'], 2); ?></p>
                    <p><strong>Remaining Amount:</strong> $<?php echo number_format($loan['amount'] - $loan['paid_amount'], 2); ?></p>
                </div>
                
                <?php if ($loan['status'] == 'pending'): ?>
                    <div class="actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="button">Approve Loan</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="button danger">Reject Loan</button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <?php if ($loan['status'] == 'approved'): ?>
                    <div class="actions">
                        <form method="POST">
                            <input type="hidden" name="action" value="disburse">
                            <button type="submit" class="button">Disburse Loan</button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <?php if ($loan['status'] == 'disbursed'): ?>
                    <div class="payment-section">
                        <h2>Record Payment</h2>
                        <form method="POST" class="payment-form">
                            <div class="form-group">
                                <label>Payment Amount:</label>
                                <input type="number" name="payment_amount" step="0.01" required>
                            </div>
                            <button type="submit" class="button">Record Payment</button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <div class="payment-history">
                    <h2>Payment History</h2>
                    <?php if (empty($payments)): ?>
                        <p>No payments recorded yet.</p>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                        <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html> 