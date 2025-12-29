<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_GET['id'] ?? 0;

// Fetch student details
$stmt = $conn->prepare("
    SELECT u.*, tp.* 
    FROM users u 
    LEFT JOIN training_profiles tp ON u.user_id = tp.user_id 
    WHERE u.user_id = ? AND u.role = 'student'
");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: manage.php");
    exit();
}

// Update attendance status if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $activity_id = $_POST['activity_id'];
    $status = $_POST['status'];
    
    try {
        // Check if record exists
        $check_stmt = $conn->prepare("
            SELECT participant_id FROM activity_participants 
            WHERE user_id = ? AND activity_id = ?
        ");
        $check_stmt->execute([$student_id, $activity_id]);
        
        if ($check_stmt->fetch()) {
            // Update existing record
            $update_stmt = $conn->prepare("
                UPDATE activity_participants 
                SET status = ? 
                WHERE user_id = ? AND activity_id = ?
            ");
            $update_stmt->execute([$status, $student_id, $activity_id]);
        } else {
            // Insert new record
            $insert_stmt = $conn->prepare("
                INSERT INTO activity_participants (user_id, activity_id, status) 
                VALUES (?, ?, ?)
            ");
            $insert_stmt->execute([$student_id, $activity_id, $status]);
        }
        
        $success_message = "Attendance status updated successfully!";
    } catch (Exception $e) {
        $error_message = "Error updating status: " . $e->getMessage();
    }
}

// Fetch all activities with participation status
$stmt = $conn->prepare("
    SELECT 
        a.*,
        COALESCE(ap.status, 'not_registered') as participation_status,
        ap.registration_date
    FROM activities a
    LEFT JOIN activity_participants ap ON a.activity_id = ap.activity_id AND ap.user_id = ?
    ORDER BY a.start_datetime DESC
");
$stmt->execute([$student_id]);
$activities = $stmt->fetchAll();

// Calculate statistics
$total_activities = count($activities);
$attended = 0;
$absent = 0;
$registered = 0;

foreach ($activities as $activity) {
    switch($activity['participation_status']) {
        case 'attended':
            $attended++;
            break;
        case 'absent':
            $absent++;
            break;
        case 'registered':
            $registered++;
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Student Activities History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            background-color: #f8f9fa;
        }

        .breadcrumb {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .page-header {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        .stats-card {
            border: none;
            border-radius: 10px;
            transition: transform 0.2s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card .card-body {
            padding: 1.5rem;
        }

        .stats-card .card-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-card h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .activities-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-select {
            border-radius: 6px;
            padding: 0.375rem 2rem 0.375rem 0.75rem;
        }

        .btn-update {
            background-color: var(--primary-color);
            border: none;
            padding: 0.375rem 1rem;
            font-weight: 500;
        }

        .btn-update:hover {
            background-color: var(--secondary-color);
        }

        .activity-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .activity-description {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .datetime-info {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="manage.php">Manage Students</a></li>
                <li class="breadcrumb-item active">Activities History</li>
            </ol>
        </nav>

        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-history me-2"></i>Activities History
                </h2>
                <p class="text-muted mb-0">
                    Training record for <?php echo htmlspecialchars($student['full_name']); ?>
                </p>
            </div>
            <a href="view_record.php?id=<?php echo $student_id; ?>" class="btn btn-primary">
                <i class="fas fa-user me-2"></i>View Full Profile
            </a>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-calendar-alt me-2"></i>Total Activities</h5>
                        <h2><?php echo $total_activities; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-check-circle me-2"></i>Attended</h5>
                        <h2><?php echo $attended; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-danger text-white">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-times-circle me-2"></i>Absent</h5>
                        <h2><?php echo $absent; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-clock me-2"></i>Registered</h5>
                        <h2><?php echo $registered; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activities Table -->
        <div class="activities-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Registration Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activities as $activity): ?>
                            <tr>
                                <td>
                                    <strong class="activity-title"><?php echo htmlspecialchars($activity['title']); ?></strong>
                                    <br>
                                    <small class="text-muted activity-description"><?php echo htmlspecialchars($activity['description']); ?></small>
                                </td>
                                <td>
                                    <span class="datetime-info">
                                        <?php echo date('M d, Y h:i A', strtotime($activity['start_datetime'])); ?>
                                        <br>
                                        <small class="text-muted">
                                            to <?php echo date('h:i A', strtotime($activity['end_datetime'])); ?>
                                        </small>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $status_class = match($activity['participation_status']) {
                                        'attended' => 'bg-success',
                                        'absent' => 'bg-danger',
                                        'registered' => 'bg-info',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?php echo $status_class; ?>">
                                        <?php echo ucfirst($activity['participation_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($activity['registration_date']): ?>
                                        <?php echo date('M d, Y h:i A', strtotime($activity['registration_date'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="activity_id" value="<?php echo $activity['activity_id']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                                            <option value="registered" <?php echo $activity['participation_status'] == 'registered' ? 'selected' : ''; ?>>Registered</option>
                                            <option value="attended" <?php echo $activity['participation_status'] == 'attended' ? 'selected' : ''; ?>>Attended</option>
                                            <option value="absent" <?php echo $activity['participation_status'] == 'absent' ? 'selected' : ''; ?>>Absent</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-update">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 