<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get customer ID from URL
$customer_id = $_GET['id'] ?? 0;

// Fetch customer details with loan officer information
$stmt = $conn->prepare("SELECT c.*, u.username as officer_name 
                       FROM customers c 
                       LEFT JOIN users u ON c.assigned_officer_id = u.user_id 
                       WHERE c.customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

// Check if customer exists and user has permission to view
if (!$customer || ($_SESSION['role'] != 'administrator' && 
    $customer['assigned_officer_id'] != $_SESSION['user_id'])) {
    header('Location: customers.php');
    exit();
}

// Fetch customer's loans
$stmt = $conn->prepare("SELECT * FROM loans WHERE customer_id = ? ORDER BY created_at DESC");
$stmt->execute([$customer_id]);
$loans = $stmt->fetchAll();

// Calculate total loans and outstanding amount
$total_loans = 0;
$total_outstanding = 0;
foreach ($loans as $loan) {
    if ($loan['status'] == 'disbursed') {
        $total_loans += $loan['amount'];
        
        // Get payments for this loan
        $stmt = $conn->prepare("SELECT SUM(amount) as paid FROM payments WHERE loan_id = ?");
        $stmt->execute([$loan['loan_id']]);
        $paid = $stmt->fetch()['paid'] ?? 0;
        
        $total_outstanding += ($loan['amount'] - $paid);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Customer - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <div class="content-header">
                <h1>Customer Details</h1>
                <div class="actions">
                    <a href="edit_customer.php?id=<?php echo $customer_id; ?>" class="button">Edit Customer</a>
                    <a href="loan_application.php?customer_id=<?php echo $customer_id; ?>" class="button">New Loan</a>
                    <a href="customers.php" class="button secondary">Back to List</a>
                </div>
            </div>
            
            <div class="customer-details">
                <div class="detail-section">
                    <h2>Personal Information</h2>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Full Name:</label>
                            <span><?php echo htmlspecialchars($customer['full_name']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Email:</label>
                            <span><?php echo htmlspecialchars($customer['email']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Phone:</label>
                            <span><?php echo htmlspecialchars($customer['phone']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Address:</label>
                            <span><?php echo htmlspecialchars($customer['address']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Assigned Officer:</label>
                            <span><?php echo htmlspecialchars($customer['officer_name'] ?? 'Unassigned'); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h2>Loan Summary</h2>
                    <div class="stats-container">
                        <div class="stat-box">
                            <h3>Total Loans</h3>
                            <p>₱<?php echo number_format($total_loans, 2); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3>Outstanding Amount</h3>
                            <p>₱<?php echo number_format($total_outstanding, 2); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h2>Loan History</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Loan ID</th>
                                <th>Amount</th>
                                <th>Purpose</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <td><?php echo $loan['loan_id']; ?></td>
                                    <td>₱<?php echo number_format($loan['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($loan['purpose']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $loan['status']; ?>">
                                            <?php echo ucfirst($loan['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($loan['created_at'])); ?></td>
                                    <td>
                                        <a href="view_loan.php?id=<?php echo $loan['loan_id']; ?>" 
                                           class="button small">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html> 