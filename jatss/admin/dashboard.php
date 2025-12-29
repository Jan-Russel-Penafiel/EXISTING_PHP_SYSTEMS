<?php
session_start();
require_once '../config/database.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_jobs.php">Manage Jobs</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="view_applications.php">Applications</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Admin Dashboard</h2>
        
        <!-- Quick Statistics -->
        <div class="stats-container">
            <div class="stat-box">
                <h3>Active Jobs</h3>
                <?php
                $stmt = $conn->query("SELECT COUNT(*) FROM job_posts WHERE status = 'open'");
                echo $stmt->fetchColumn();
                ?>
            </div>
            
            <div class="stat-box">
                <h3>New Applications</h3>
                <?php
                $stmt = $conn->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'");
                echo $stmt->fetchColumn();
                ?>
            </div>
            
            <div class="stat-box">
                <h3>Scheduled Interviews</h3>
                <?php
                $stmt = $conn->query("SELECT COUNT(*) FROM interviews WHERE status = 'scheduled'");
                echo $stmt->fetchColumn();
                ?>
            </div>
        </div>
    </div>
</body>
</html> 