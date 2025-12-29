<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'administrator') {
    header('Location: login.php');
    exit();
}

// Fetch pending loans
$stmt = $conn->query("SELECT l.*, c.full_name as customer_name, u.username as officer_name 
                      FROM loans l 
                      JOIN customers c ON l.customer_id = c.customer_id 
                      JOIN users u ON c.assigned_officer_id = u.user_id 
                      WHERE l.status = 'pending'");
$pending_loans = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $loan_id = $_POST['loan_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE loans SET status = ? WHERE loan_id = ?");
    $stmt->execute([$status, $loan_id]);
    
    header('Location: loan_approval.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Approval - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Loan Approval</h1>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Loan Officer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_loans as $loan): ?>
                        <tr>
                            <td><?php echo $loan['loan_id']; ?></td>
                            <td><?php echo htmlspecialchars($loan['customer_name']); ?></td>
                            <td>$<?php echo number_format($loan['amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($loan['purpose']); ?></td>
                            <td><?php echo htmlspecialchars($loan['officer_name']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="loan_id" value="<?php echo $loan['loan_id']; ?>">
                                    <button type="submit" name="status" value="approved" class="button small success">Approve</button>
                                    <button type="submit" name="status" value="rejected" class="button small danger">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html> 