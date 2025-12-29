<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'head') {
    header('Location: ../login.php');
    exit();
}

// Get applications pending approval
$stmt = $conn->query("
    SELECT COUNT(*) FROM applications 
    WHERE status = 'approved' AND head_approval_status IS NULL
");
$pending_approval = $stmt->fetchColumn();

// Get recently approved/rejected applications
$stmt = $conn->query("
    SELECT COUNT(*) FROM applications 
    WHERE head_approval_status IS NOT NULL 
    AND updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
");
$recent_decisions = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Head of Office Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="pending_approvals.php">Pending Approvals</a>
        <a href="approved_applications.php">Approved Applications</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Head of Office Dashboard</h2>
        
        <div class="stats-container">
            <div class="stat-box">
                <h3>Pending Approvals</h3>
                <div class="stat-number"><?php echo $pending_approval; ?></div>
                <a href="pending_approvals.php" class="btn-view">Review</a>
            </div>
            
            <div class="stat-box">
                <h3>Recent Decisions</h3>
                <div class="stat-number"><?php echo $recent_decisions; ?></div>
                <a href="approved_applications.php" class="btn-view">View</a>
            </div>
        </div>
    </div>
</body>
</html> 