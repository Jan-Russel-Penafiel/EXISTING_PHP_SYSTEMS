<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get current date
$current_date = date('Y-m-d H:i:s');

// Fetch upcoming activities
$stmt = $conn->prepare("
    SELECT * FROM activities 
    WHERE start_datetime >= ? 
    ORDER BY start_datetime ASC
");
$stmt->execute([$current_date]);
$upcoming_activities = $stmt->fetchAll();

// Fetch past activities
$stmt = $conn->prepare("
    SELECT * FROM activities 
    WHERE start_datetime < ? 
    ORDER BY start_datetime DESC
");
$stmt->execute([$current_date]);
$past_activities = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Training Activities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
        }

        body {
            background-color: #f8f9fa;
        }

        .page-header {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        .page-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 0;
        }

        .activity-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            background: white;
        }

        .activity-card .card-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
            border-radius: 10px 10px 0 0;
        }

        .activity-item {
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 1rem;
            padding: 1.5rem;
            transition: transform 0.2s;
        }

        .activity-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .activity-title {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .activity-description {
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .datetime-info {
            display: flex;
            align-items: center;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }

        .datetime-info i {
            width: 20px;
            margin-right: 0.5rem;
        }

        .countdown-badge {
            background-color: var(--accent-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            padding: 1rem;
            border: none;
        }

        .breadcrumb {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Training Activities</li>
            </ol>
        </nav>

        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-calendar-alt me-2"></i>Training Activities Calendar
            </h2>
        </div>

        <!-- Upcoming Activities -->
        <div class="activity-card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Upcoming Training Sessions</h4>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_activities)): ?>
                    <p class="text-muted"><i class="fas fa-info-circle me-2"></i>No upcoming training sessions scheduled.</p>
                <?php else: ?>
                    <?php foreach ($upcoming_activities as $activity): ?>
                        <div class="activity-item">
                            <h5 class="activity-title"><?php echo htmlspecialchars($activity['title']); ?></h5>
                            <p class="activity-description"><?php echo htmlspecialchars($activity['description']); ?></p>
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="datetime-info">
                                        <i class="fas fa-play-circle text-success"></i>
                                        <?php echo date('M d, Y h:i A', strtotime($activity['start_datetime'])); ?>
                                    </div>
                                    <div class="datetime-info">
                                        <i class="fas fa-stop-circle text-danger"></i>
                                        <?php echo date('M d, Y h:i A', strtotime($activity['end_datetime'])); ?>
                                    </div>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <?php
                                    $start = new DateTime($activity['start_datetime']);
                                    $now = new DateTime();
                                    $interval = $now->diff($start);
                                    ?>
                                    <span class="countdown-badge">
                                        <i class="fas fa-clock me-1"></i>
                                        Starts in <?php echo $interval->days; ?> days
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Past Activities -->
        <div class="activity-card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-history me-2"></i>Completed Training Sessions</h4>
            </div>
            <div class="card-body">
                <?php if (empty($past_activities)): ?>
                    <p class="text-muted">No past activities found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($past_activities as $activity): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($activity['title']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($activity['description'], 0, 100)) . '...'; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($activity['start_datetime'])); ?></td>
                                        <td>
                                            <?php
                                            $start = new DateTime($activity['start_datetime']);
                                            $end = new DateTime($activity['end_datetime']);
                                            $duration = $start->diff($end);
                                            echo $duration->format('%h hours %i minutes');
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 