<?php
session_start();
require_once 'config/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get statistics based on user role
if ($_SESSION['role'] == 'administrator') {
    // Admin dashboard data
    $stmt = $conn->query("SELECT COUNT(*) FROM loans WHERE status = 'pending'");
    $pending_loans = $stmt->fetchColumn();
    
    $stmt = $conn->query("SELECT COUNT(*) FROM customers");
    $total_customers = $stmt->fetchColumn();
    
    $stmt = $conn->query("SELECT SUM(amount) FROM loans WHERE status = 'disbursed'");
    $total_disbursed = $stmt->fetchColumn();
} else {
    // Loan officer dashboard data
    $stmt = $conn->prepare("SELECT COUNT(*) FROM loans l 
                           JOIN customers c ON l.customer_id = c.customer_id 
                           WHERE c.assigned_officer_id = ? AND l.status = 'pending'");
    $stmt->execute([$_SESSION['user_id']]);
    $pending_loans = $stmt->fetchColumn();
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM customers WHERE assigned_officer_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_customers = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Microfinance System</title>
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
    <?php include 'includes/sidebar.php'; ?>

        
        <main class="content">
            <h1>Welcome, Admin</h1>
            
            <div class="stats-container">
                <div class="stat-box">
                    <h3>Pending Loans</h3>
                    <p><?php echo $pending_loans; ?></p>
                </div>
                <div class="stat-box">
                    <h3>Total Customers</h3>
                    <p><?php echo $total_customers; ?></p>
                </div>
                <?php if ($_SESSION['role'] == 'administrator'): ?>
                <div class="stat-box">
                    <h3>Total Disbursed</h3>
                    <p>$<?php echo number_format($total_disbursed, 2); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <a href="loan_application.php" class="button">New Loan Application</a>
                <a href="add_customer.php" class="button">Add Customer</a>
                <a href="payments.php" class="button">Record Payment</a>
            </div>
        </main>
    </div>
</body>
</html> 