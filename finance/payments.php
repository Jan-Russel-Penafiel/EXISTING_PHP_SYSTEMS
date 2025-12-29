<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $conn->prepare("INSERT INTO payments (loan_id, amount, payment_date, status) 
                               VALUES (?, ?, ?, 'completed')");
        $stmt->execute([
            $_POST['loan_id'],
            $_POST['amount'],
            $_POST['payment_date']
        ]);
        
        $success = "Payment recorded successfully!";
    } catch(PDOException $e) {
        $error = "Error recording payment: " . $e->getMessage();
    }
}

// Fetch active loans and their payments
if ($_SESSION['role'] == 'administrator') {
    $stmt = $conn->query("SELECT l.*, c.full_name as customer_name,
                         COALESCE((SELECT SUM(amount) FROM payments WHERE loan_id = l.loan_id), 0) as paid_amount
                         FROM loans l 
                         JOIN customers c ON l.customer_id = c.customer_id 
                         WHERE l.status = 'disbursed'");
} else {
    $stmt = $conn->prepare("SELECT l.*, c.full_name as customer_name,
                           COALESCE((SELECT SUM(amount) FROM payments WHERE loan_id = l.loan_id), 0) as paid_amount
                           FROM loans l 
                           JOIN customers c ON l.customer_id = c.customer_id 
                           WHERE l.status = 'disbursed' AND c.assigned_officer_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

// Add error checking for the query
if (!$stmt) {
    die("Error executing query: " . $conn->errorInfo()[2]);
}

$active_loans = $stmt->fetchAll();

// Add error checking for empty results
if (empty($active_loans)) {
    $error = "No active loans found.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Tracking - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Payment Tracking</h1>
            
            <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            
            <div class="payment-form">
                <h2>Record New Payment</h2>
                <?php if (empty($active_loans)): ?>
                    <p class="error">No active loans available for payment recording.</p>
                <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Select Loan:</label>
                        <select name="loan_id" required>
                            <option value="">Select a loan</option>
                            <?php foreach ($active_loans as $loan): ?>
                                <option value="<?php echo $loan['loan_id']; ?>">
                                    Loan #<?php echo $loan['loan_id']; ?> - 
                                    <?php echo htmlspecialchars($loan['customer_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Amount:</label>
                        <input type="number" name="amount" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Date:</label>
                        <input type="date" name="payment_date" required>
                    </div>
                    
                    <button type="submit">Record Payment</button>
                </form>
                <?php endif; ?>
            </div>
            
            <h2>Active Loans</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Remaining</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($active_loans as $loan): ?>
                        <tr>
                            <td><?php echo $loan['loan_id']; ?></td>
                            <td><?php echo htmlspecialchars($loan['customer_name']); ?></td>
                            <td>₱<?php echo number_format($loan['amount'], 2); ?></td>
                            <td>₱<?php echo number_format($loan['paid_amount'] ?? 0, 2); ?></td>
                            <td>₱<?php echo number_format($loan['amount'] - ($loan['paid_amount'] ?? 0), 2); ?></td>
                            <td>
                                <a href="payment_history.php?loan_id=<?php echo $loan['loan_id']; ?>" 
                                   class="button small">View History</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html> 