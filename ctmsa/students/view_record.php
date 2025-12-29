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

// Fetch all activities for this student (including those without participation)
$stmt = $conn->prepare("
    SELECT 
        a.*,
        COALESCE(ap.status, 'not_registered') as participation_status
    FROM activities a
    LEFT JOIN activity_participants ap ON a.activity_id = ap.activity_id AND ap.user_id = ?
    ORDER BY a.start_datetime DESC
");
$stmt->execute([$student_id]);
$activities = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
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
        
        .info-card {
            background-color: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        
        .info-card .card-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
            border-radius: 10px 10px 0 0;
        }
        
        .info-card .card-body {
            padding: 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        
        .info-item:hover {
            background-color: #f8f9fa;
        }
        
        .info-label {
            color: var(--secondary-color);
            font-weight: 500;
            margin-right: 1rem;
            min-width: 120px;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem;
        }
        
        .btn-back {
            background-color: var(--secondary-color);
            border: none;
            padding: 0.5rem 1.5rem;
        }
        
        .btn-back:hover {
            background-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h2 class="page-title">
                <i class="fas fa-user-graduate me-2"></i>Student Record
            </h2>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <i class="fas fa-id-card me-2"></i>Personal Information
            </div>
            <div class="card-body">
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-user me-2"></i>Name:</span>
                    <span><?php echo htmlspecialchars($student['full_name'] ?? 'Not Set'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-envelope me-2"></i>Email:</span>
                    <span><?php echo htmlspecialchars($student['email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-building me-2"></i>Department:</span>
                    <span><?php echo htmlspecialchars($student['department'] ?? 'Not Set'); ?></span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Activity History
            </div>
            <div class="card-body">
                <?php if (empty($activities)): ?>
                    <p class="text-muted"><i class="fas fa-info-circle me-2"></i>No activities found for this student.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-calendar-alt me-2"></i>Activity</th>
                                    <th><i class="fas fa-clock me-2"></i>Date</th>
                                    <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                    <th><i class="fas fa-check-circle me-2"></i>Participation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activities as $activity): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($activity['title']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($activity['start_datetime'])); ?></td>
                                    <td>
                                        <?php 
                                        $now = new DateTime();
                                        $start = new DateTime($activity['start_datetime']);
                                        if ($now < $start) {
                                            echo '<span class="badge bg-warning">Upcoming</span>';
                                        } else {
                                            echo '<span class="badge bg-success">Completed</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        switch($activity['participation_status']) {
                                            case 'registered':
                                                echo '<span class="badge bg-info">Registered</span>';
                                                break;
                                            case 'attended':
                                                echo '<span class="badge bg-success">Attended</span>';
                                                break;
                                            case 'absent':
                                                echo '<span class="badge bg-danger">Absent</span>';
                                                break;
                                            default:
                                                echo '<span class="badge bg-secondary">Not Registered</span>';
                                        }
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
        
        <a href="manage.php" class="btn btn-secondary btn-back">
            <i class="fas fa-arrow-left me-2"></i>Back to Student List
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 