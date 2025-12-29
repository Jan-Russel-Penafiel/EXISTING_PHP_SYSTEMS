<?php
session_start();
require_once '../config/database.php';

if (!$conn) {
    error_log("Database connection failed");
    die("Database connection failed");
}



// Get date range from query parameters or default to last 30 days
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));

// Validate date format
if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $start_date) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $end_date)) {
    $error = "Invalid date format";
    $start_date = date('Y-m-d', strtotime('-30 days'));
    $end_date = date('Y-m-d');
}

// Ensure start_date is not after end_date
if (strtotime($start_date) > strtotime($end_date)) {
    $temp = $start_date;
    $start_date = $end_date;
    $end_date = $temp;
}

try {
    // Verify tables exist
    $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('transactions', $tables) || 
        !in_array('trips', $tables) || 
        !in_array('routes', $tables) || 
        !in_array('buses', $tables)) {
        error_log("Missing required tables");
        throw new PDOException("Database schema error");
    }
    
    // Get total revenue
    $stmt = $conn->prepare("SELECT SUM(amount) as total_revenue 
        FROM transactions 
        WHERE DATE(transaction_date) BETWEEN ? AND ?");
    if (!$stmt) {
        error_log("Query preparation failed: " . $conn->errorInfo()[2]);
        throw new PDOException("Query preparation failed");
    }
    
    $result = $stmt->execute([$start_date, $end_date]);
    if (!$result) {
        error_log("Query execution failed: " . $stmt->errorInfo()[2]);
        throw new PDOException("Query execution failed");
    }
    
    $revenue = $stmt->fetch()['total_revenue'] ?? 0;

    // Get total trips
    $stmt = $conn->prepare("SELECT COUNT(*) as total_trips 
        FROM trips 
        WHERE DATE(departure_time) BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $total_trips = $stmt->fetch()['total_trips'];

    // Get trips by route
    $stmt = $conn->prepare("SELECT r.route_name, COUNT(t.id) as trip_count 
        FROM trips t 
        JOIN routes r ON t.route_id = r.route_id 
        WHERE DATE(t.departure_time) BETWEEN ? AND ?
        GROUP BY r.route_id, r.route_name 
        ORDER BY trip_count DESC");
    $stmt->execute([$start_date, $end_date]);
    $trips_by_route = $stmt->fetchAll();

    // Get revenue by bus
    $stmt = $conn->prepare("SELECT b.bus_number, SUM(tr.amount) as revenue 
        FROM transactions tr 
        JOIN trips t ON tr.trip_id = t.trip_id 
        JOIN buses b ON t.bus_id = b.bus_id 
        WHERE DATE(tr.transaction_date) BETWEEN ? AND ?
        GROUP BY b.bus_id, b.bus_number 
        ORDER BY revenue DESC");
    $stmt->execute([$start_date, $end_date]);
    $revenue_by_bus = $stmt->fetchAll();

} catch(PDOException $e) {
    error_log("Reports error: " . $e->getMessage());
    error_log("SQL State: " . $e->getCode());
    error_log("Stack trace: " . $e->getTraceAsString());
    $error = "An error occurred while generating reports. Please try again later.";
    $revenue = 0;
    $total_trips = 0;
    $trips_by_route = [];
    $revenue_by_bus = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Reports & Analytics</h2>
                <form class="date-filter">
                    <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" max="<?php echo date('Y-m-d'); ?>">
                    <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" max="<?php echo date('Y-m-d'); ?>">
                    <?php $csrf_token = bin2hex(random_bytes(32)); $_SESSION['csrf_token'] = $csrf_token; ?>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <button type="submit" class="btn-primary">Filter</button>
                </form>
            </header>

            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <p class="stat-value">₱<?php echo number_format($revenue, 2); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Trips</h3>
                    <p class="stat-value"><?php echo number_format($total_trips); ?></p>
                </div>
            </div>

            <div class="charts-grid">
                <div class="chart-container">
                    <h3>Trips by Route</h3>
                    <canvas id="routeChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Revenue by Bus</h3>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="data-tables">
                <div class="table-container">
                    <h3>Top Routes</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Total Trips</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($trips_by_route as $route): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($route['route_name']); ?></td>
                                <td><?php echo $route['trip_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-container">
                    <h3>Bus Revenue</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Bus Number</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($revenue_by_bus as $bus): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                <td>₱<?php echo number_format($bus['revenue'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
    // Prepare data for charts
    const routeData = {
        labels: <?php echo json_encode(array_column($trips_by_route, 'route_name')); ?>,
        values: <?php echo json_encode(array_column($trips_by_route, 'trip_count')); ?>
    };

    const revenueData = {
        labels: <?php echo json_encode(array_column($revenue_by_bus, 'bus_number')); ?>,
        values: <?php echo json_encode(array_column($revenue_by_bus, 'revenue')); ?>
    };

    // Create charts
    new Chart(document.getElementById('routeChart'), {
        type: 'bar',
        data: {
            labels: routeData.labels,
            datasets: [{
                label: 'Number of Trips',
                data: routeData.values,
                backgroundColor: '#4e73df'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueData.labels,
            datasets: [{
                label: 'Revenue (₱)',
                data: revenueData.values,
                backgroundColor: '#1cc88a'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
    </script>

    <style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 20px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .stat-value {
        font-size: 24px;
        font-weight: bold;
        color: #4e73df;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin: 20px;
    }

    .chart-container {
        background: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        height: 400px;
    }

    @media (max-width: 768px) {
        .stats-grid,
        .charts-grid,
        .data-tables {
            grid-template-columns: 1fr;
        }
        
        .chart-container {
            height: 300px;
        }
        
        .date-filter {
            flex-direction: column;
        }
    }

    .data-tables {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin: 20px;
    }

    .table-container {
        background: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .date-filter {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .date-filter input[type="date"] {
        padding: 5px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    </style>
</body>
</html> 