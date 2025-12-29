<?php
session_start();
require_once 'config/db_connect.php';

// Only administrators can access reports
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'administrator') {
    header('Location: dashboard.php');
    exit();
}

// Get date range from query parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // First day of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Today

// Fetch summary statistics
$stmt = $conn->prepare("SELECT 
    COUNT(DISTINCT l.loan_id) as total_loans,
    SUM(l.amount) as total_amount,
    COUNT(DISTINCT CASE WHEN l.status = 'approved' THEN l.loan_id END) as approved_loans,
    COUNT(DISTINCT CASE WHEN l.status = 'rejected' THEN l.loan_id END) as rejected_loans,
    SUM(CASE WHEN l.status = 'disbursed' THEN l.amount END) as disbursed_amount
    FROM loans l
    WHERE l.created_at BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$summary = $stmt->fetch();

// Fetch loan officer performance
$stmt = $conn->prepare("SELECT 
    u.username,
    COUNT(DISTINCT l.loan_id) as total_loans,
    COUNT(DISTINCT CASE WHEN l.status = 'approved' THEN l.loan_id END) as approved_loans,
    SUM(CASE WHEN l.status = 'disbursed' THEN l.amount END) as disbursed_amount
    FROM users u
    LEFT JOIN customers c ON u.user_id = c.assigned_officer_id
    LEFT JOIN loans l ON c.customer_id = l.customer_id
    WHERE u.role = 'loan_officer'
    AND (l.created_at BETWEEN ? AND ? OR l.created_at IS NULL)
    GROUP BY u.user_id");
$stmt->execute([$start_date, $end_date]);
$officer_performance = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Reports</h1>
            
            <div class="report-filters">
                <form method="GET">
                    <div class="form-group">
                        <label>Start Date:</label>
                        <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>End Date:</label>
                        <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    
                    <button type="submit">Generate Report</button>
                </form>
            </div>
            
            <div class="report-summary">
                <h2>Summary Statistics</h2>
                <div class="stats-container">
                    <div class="stat-box">
                        <h3>Total Loans</h3>
                        <p><?php echo $summary['total_loans']; ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Total Amount</h3>
                        <p>$<?php echo number_format($summary['total_amount'], 2); ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Approved Loans</h3>
                        <p><?php echo $summary['approved_loans']; ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Rejected Loans</h3>
                        <p><?php echo $summary['rejected_loans']; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="officer-performance">
                <h2>Loan Officer Performance</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Officer Name</th>
                            <th>Total Loans</th>
                            <th>Approved Loans</th>
                            <th>Disbursed Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($officer_performance as $officer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($officer['username']); ?></td>
                                <td><?php echo $officer['total_loans']; ?></td>
                                <td><?php echo $officer['approved_loans']; ?></td>
                                <td>$<?php echo number_format($officer['disbursed_amount'] ?? 0, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html> 