<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Date range filter
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Prepare the base query
$query = "SELECT 
    t.*, 
    u.username,
    (SELECT COUNT(*) FROM comments c WHERE c.ticket_id = t.ticket_id) as comment_count,
    (SELECT MIN(c2.created_at) FROM comments c2 WHERE c2.ticket_id = t.ticket_id) as first_response,
    TIMESTAMPDIFF(HOUR, t.created_at, 
        CASE 
            WHEN t.status = 'closed' THEN 
                (SELECT MIN(c3.created_at) FROM comments c3 WHERE c3.ticket_id = t.ticket_id AND t.status = 'closed')
            ELSE NULL 
        END
    ) as resolution_time
    FROM tickets t
    JOIN users u ON t.user_id = u.id
    WHERE t.created_at BETWEEN ? AND ?";

$stmt = $conn->prepare($query);
$stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
$tickets = $stmt->fetchAll();

// Calculate statistics
$total_tickets = count($tickets);
$avg_resolution_time = 0;
$resolved_count = 0;
$priority_stats = ['high' => 0, 'medium' => 0, 'low' => 0];
$status_stats = ['open' => 0, 'in_progress' => 0, 'closed' => 0];

foreach ($tickets as $ticket) {
    $priority_stats[$ticket['priority']]++;
    $status_stats[$ticket['status']]++;
    
    if ($ticket['resolution_time'] !== null) {
        $avg_resolution_time += $ticket['resolution_time'];
        $resolved_count++;
    }
}

$avg_resolution_time = $resolved_count > 0 ? round($avg_resolution_time / $resolved_count, 2) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h2>Ticket Reports</h2>

        <!-- Date Range Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" 
                               value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control" 
                               value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary d-block">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Tickets</h5>
                        <h3><?php echo $total_tickets; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Avg Resolution Time</h5>
                        <h3><?php echo $avg_resolution_time; ?> hours</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Resolution Rate</h5>
                        <h3><?php echo $total_tickets > 0 ? round(($status_stats['closed'] / $total_tickets) * 100, 1) : 0; ?>%</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Active Tickets</h5>
                        <h3><?php echo $status_stats['open'] + $status_stats['in_progress']; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Report Table -->
        <div class="card">
            <div class="card-body">
                <h5>Detailed Report</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created By</th>
                                <th>Created At</th>
                                <th>Resolution Time</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td><?php echo $ticket['ticket_id']; ?></td>
                                <td><?php echo $ticket['subject']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $ticket['status'] === 'open' ? 'warning' : 
                                            ($ticket['status'] === 'in_progress' ? 'info' : 'success'); 
                                    ?>">
                                        <?php echo ucfirst($ticket['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $ticket['priority'] === 'high' ? 'danger' : 
                                            ($ticket['priority'] === 'medium' ? 'warning' : 'success'); 
                                    ?>">
                                        <?php echo ucfirst($ticket['priority']); ?>
                                    </span>
                                </td>
                                <td><?php echo $ticket['username']; ?></td>
                                <td><?php echo $ticket['created_at']; ?></td>
                                <td><?php echo $ticket['resolution_time'] ? $ticket['resolution_time'] . ' hours' : 'N/A'; ?></td>
                                <td><?php echo $ticket['comment_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Export Buttons -->
                <div class="mt-3">
                    <a href="export_csv.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                       class="btn btn-success">Export to CSV</a>
                    <a href="export_pdf.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                       class="btn btn-danger">Export to PDF</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 