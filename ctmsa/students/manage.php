<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch all students
$stmt = $conn->prepare("
    SELECT u.*, tp.full_name, tp.department 
    FROM users u 
    LEFT JOIN training_profiles tp ON u.user_id = tp.user_id 
    WHERE u.role = 'student'
    ORDER BY tp.full_name
");
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Manage Students</title>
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
        
        .btn-add-student {
            background-color: var(--primary-color);
            border: none;
            padding: 0.5rem 1.5rem;
        }
        
        .btn-add-student:hover {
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
        
        .btn-view {
            background-color: var(--accent-color);
            border: none;
        }
        
        .btn-edit {
            background-color: #f39c12;
            border: none;
        }
        
        .btn-activities {
            background-color: var(--secondary-color);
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
                    <i class="fas fa-user-graduate me-2"></i>Student Records
                </h2>
            </div>
            
            <a href="add_student.php" class="btn btn-primary btn-add-student">
                <i class="fas fa-plus me-2"></i>Add New Student
            </a>
        </div>
        
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Name</th>
                        <th><i class="fas fa-id-badge me-2"></i>Username</th>
                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                        <th><i class="fas fa-building me-2"></i>Department</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['full_name'] ?? 'Not Set'); ?></td>
                        <td><?php echo htmlspecialchars($student['username']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td><?php echo htmlspecialchars($student['department'] ?? 'Not Set'); ?></td>
                        <td class="action-buttons">
                            <a href="view_record.php?id=<?php echo $student['user_id']; ?>" 
                               class="btn btn-sm btn-view">
                               <i class="fas fa-eye me-1"></i>View
                            </a>
                            <a href="edit_student.php?id=<?php echo $student['user_id']; ?>" 
                               class="btn btn-sm btn-edit">
                               <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="activities_history.php?id=<?php echo $student['user_id']; ?>" 
                               class="btn btn-sm btn-activities">
                               <i class="fas fa-history me-1"></i>Activities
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