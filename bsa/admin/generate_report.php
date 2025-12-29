<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Default to current month if no date range is specified
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

// Fetch report data
$stmt = $conn->prepare("SELECT 
    COUNT(DISTINCT t.id) as total_trips,
    COUNT(DISTINCT b.id) as active_buses,
    COUNT(DISTINCT u.id) as active_operators,
    (SELECT COUNT(*) FROM users WHERE user_type = 'passenger') as total_passengers
    FROM trips t
    LEFT JOIN buses b ON t.bus_id = b.id
    LEFT JOIN users u ON t.operator_id = u.id
    WHERE t.departure_time BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$report_data = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Report - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        <main class="content">
            <header class="dashboard-header">
                <h2><i class="fas fa-file-alt"></i> Generate Report</h2>
            </header>
            
            <div class="report-container">
                <div class="date-filter">
                    <form method="GET" action="">
                        <div class="form-group">
                            <label>Start Date:</label>
                            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>End Date:</label>
                            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </form>
                </div>

                <div class="report-summary">
                    <h3>Report Summary (<?php echo date('M d, Y', strtotime($start_date)); ?> - 
                        <?php echo date('M d, Y', strtotime($end_date)); ?>)</h3>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h4>Total Trips</h4>
                            <p><?php echo $report_data['total_trips']; ?></p>
                        </div>
                        <div class="stat-card">
                            <h4>Active Buses</h4>
                            <p><?php echo $report_data['active_buses']; ?></p>
                        </div>
                        <div class="stat-card">
                            <h4>Active Operators</h4>
                            <p><?php echo $report_data['active_operators']; ?></p>
                        </div>
                        <div class="stat-card">
                            <h4>Total Passengers</h4>
                            <p><?php echo $report_data['total_passengers']; ?></p>
                        </div>
                    </div>
                </div>

                <div class="export-options">
                    <button onclick="window.print()" class="btn-secondary">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                    <button onclick="exportToPDF()" class="btn-secondary">
                        <i class="fas fa-file-pdf"></i> Export as PDF
                    </button>
                </div>
            </div>
        </main>
    </div>
</body>
</html> 