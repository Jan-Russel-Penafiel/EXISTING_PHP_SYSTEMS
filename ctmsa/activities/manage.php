<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

// Delete activity if requested
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM activities WHERE activity_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage.php");
    exit();
}

// Fetch all activities
$stmt = $conn->prepare("SELECT a.*, u.username as creator 
                       FROM activities a 
                       JOIN users u ON a.created_by = u.user_id 
                       ORDER BY start_datetime DESC");
$stmt->execute();
$activities = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Manage Activities</title>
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
        
        .btn-create {
            background-color: var(--primary-color);
            border: none;
            padding: 0.5rem 1.5rem;
        }
        
        .btn-create:hover {
            background-color: var(--secondary-color);
        }
        
        .table-container {
            background-color: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .action-buttons .btn {
            margin: 0 0.2rem;
        }
        
        .btn-edit {
            background-color: #f39c12;
            border: none;
        }
        
        .btn-delete {
            background-color: #e74c3c;
            border: none;
        }
        
        .btn-secondary {
            background-color: var(--secondary-color);
            border: none;
            padding: 0.5rem 1.5rem;
        }
        
        .btn-secondary:hover {
            background-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="../dashboard.php" class="btn btn-secondary me-3">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <h2 class="page-title">
                    <i class="fas fa-calendar-alt me-2"></i>Manage Activities
                </h2>
            </div>
            <a href="create.php" class="btn btn-primary btn-create">
                <i class="fas fa-plus me-2"></i>Create New Activity
            </a>
        </div>
        
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-heading me-2"></i>Title</th>
                        <th><i class="fas fa-align-left me-2"></i>Description</th>
                        <th><i class="fas fa-clock me-2"></i>Start Date/Time</th>
                        <th><i class="fas fa-clock me-2"></i>End Date/Time</th>
                        <th><i class="fas fa-user me-2"></i>Created By</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $activity): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($activity['title']); ?></td>
                        <td><?php echo htmlspecialchars($activity['description']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($activity['start_datetime'])); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($activity['end_datetime'])); ?></td>
                        <td><?php echo htmlspecialchars($activity['creator']); ?></td>
                        <td class="action-buttons">
                            <a href="edit.php?id=<?php echo $activity['activity_id']; ?>" 
                               class="btn btn-sm btn-edit">
                               <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="?delete=<?php echo $activity['activity_id']; ?>" 
                               class="btn btn-sm btn-delete" 
                               onclick="return confirm('Are you sure you want to delete this activity?')">
                               <i class="fas fa-trash me-1"></i>Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 