<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get overall statistics
$stats = $conn->query("SELECT 
    COUNT(*) as total_tickets,
    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_tickets,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tickets,
    SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_tickets,
    SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_priority,
    SUM(CASE WHEN priority = 'medium' THEN 1 ELSE 0 END) as medium_priority,
    SUM(CASE WHEN priority = 'low' THEN 1 ELSE 0 END) as low_priority
    FROM tickets")->fetch();

// Get monthly statistics
$monthly_stats = $conn->query("SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as ticket_count
    FROM tickets
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
    LIMIT 12")->fetchAll();

// Get response time statistics
$response_stats = $conn->query("SELECT 
    AVG(TIMESTAMPDIFF(HOUR, t.created_at, MIN(c.created_at))) as avg_response_time
    FROM tickets t
    LEFT JOIN comments c ON t.ticket_id = c.ticket_id
    GROUP BY t.ticket_id")->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Statistics - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h2>Help Desk Statistics</h2>
        
        <!-- Status Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Tickets</h5>
                        <h2><?php echo $stats['total_tickets']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Open Tickets</h5>
                        <h2><?php echo $stats['open_tickets']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>In Progress</h5>
                        <h2><?php echo $stats['in_progress_tickets']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Closed Tickets</h5>
                        <h2><?php echo $stats['closed_tickets']; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Priority Distribution</h5>
                        <canvas id="priorityChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Monthly Tickets</h5>
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Statistics -->
        <div class="card mt-4">
            <div class="card-body">
                <h5>Response Time Statistics</h5>
                <p>Average Response Time: 
                    <?php 
                    $avg_hours = round($response_stats['avg_response_time'], 1);
                    echo $avg_hours . " hours";
                    ?>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Priority Chart
        new Chart(document.getElementById('priorityChart'), {
            type: 'pie',
            data: {
                labels: ['High', 'Medium', 'Low'],
                datasets: [{
                    data: [
                        <?php echo $stats['high_priority']; ?>,
                        <?php echo $stats['medium_priority']; ?>,
                        <?php echo $stats['low_priority']; ?>
                    ],
                    backgroundColor: ['#dc3545', '#ffc107', '#28a745']
                }]
            }
        });

        // Monthly Chart
        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_stats, 'month')); ?>,
                datasets: [{
                    label: 'Tickets per Month',
                    data: <?php echo json_encode(array_column($monthly_stats, 'ticket_count')); ?>,
                    borderColor: '#0d6efd',
                    fill: false
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
