<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch statistics
$stmt = $conn->query("SELECT 
    (SELECT COUNT(*) FROM users WHERE user_type = 'passenger') as passengers,
    (SELECT COUNT(*) FROM users WHERE user_type = 'operator') as operators,
    (SELECT COUNT(*) FROM buses) as buses,
    (SELECT COUNT(*) FROM trips WHERE DATE(departure_time) = CURDATE()) as today_trips"
);
$stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        <main class="content">
            <header class="dashboard-header">
                <h2><i class="fas fa-bus"></i> Bus Tracking Command Center</h2>
                <div class="date"><i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <h3>Total Passengers</h3>
                    <p class="stat-number"><?php echo $stats['passengers']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-id-card stat-icon"></i>
                    <h3>Bus Operators</h3>
                    <p class="stat-number"><?php echo $stats['operators']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-bus-alt stat-icon"></i>
                    <h3>Active Buses</h3>
                    <p class="stat-number"><?php echo $stats['buses']; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-route stat-icon"></i>
                    <h3>Today's Trips</h3>
                    <p class="stat-number"><?php echo $stats['today_trips']; ?></p>
                </div>
            </div>

            <div class="dashboard-panels">
                <div class="panel">
                    <h3><i class="fas fa-history"></i> Recent Activities</h3>
                    <div class="activity-list">
                        <!-- Add recent activities here -->
                    </div>
                </div>
                <div class="panel">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    <div class="quick-actions">
                        <button onclick="location.href='add_bus.php'"><i class="fas fa-plus"></i> Add New Bus</button>
                        <button onclick="location.href='add_operator.php'"><i class="fas fa-user-plus"></i> Add Operator</button>
                        <button onclick="location.href='generate_report.php'"><i class="fas fa-file-alt"></i> Generate Report</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html> 