<?php
session_start();
require_once '../config/database.php';
require_once '../includes/send_notification.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

$activity_id = $_GET['id'] ?? 0;

// Fetch activity details
$stmt = $conn->prepare("SELECT * FROM activities WHERE activity_id = ?");
$stmt->execute([$activity_id]);
$activity = $stmt->fetch();

if (!$activity) {
    header("Location: manage.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_datetime = $_POST['start_datetime'];
    $end_datetime = $_POST['end_datetime'];
    
    $stmt = $conn->prepare("UPDATE activities 
                           SET title = ?, description = ?, start_datetime = ?, end_datetime = ? 
                           WHERE activity_id = ?");
    $stmt->execute([$title, $description, $start_datetime, $end_datetime, $activity_id]);
    
    // Notify students of changes
    $stmt = $conn->prepare("SELECT email FROM users WHERE role = 'student'");
    $stmt->execute();
    $students = $stmt->fetchAll();
    
    foreach ($students as $student) {
        sendMail(
            $student['email'],
            "Activity Updated: $title",
            "An activity has been updated:<br><br>
            Title: $title<br>
            Description: $description<br>
            Start: $start_datetime<br>
            End: $end_datetime"
        );
    }
    
    header("Location: manage.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Edit Activity</title>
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
        
        .form-container {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--secondary-color);
        }
        
        .input-group-text {
            background-color: transparent;
            border-right: none;
        }
        
        .form-control {
            border-left: none;
        }
        
        .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
        }
        
        .btn-update {
            background-color: var(--primary-color);
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
        }
        
        .btn-update:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-cancel {
            background-color: #95a5a6;
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
        }
        
        .btn-cancel:hover {
            background-color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-edit me-2"></i>Edit Training Activity
            </h2>
        </div>
        
        <div class="form-container">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-heading me-2"></i>Activity Title
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-heading"></i></span>
                        <input type="text" name="title" class="form-control" 
                               value="<?php echo htmlspecialchars($activity['title']); ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-align-left me-2"></i>Description
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                        <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($activity['description']); ?></textarea>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-clock me-2"></i>Start Date & Time
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            <input type="datetime-local" name="start_datetime" class="form-control" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($activity['start_datetime'])); ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-clock me-2"></i>End Date & Time
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            <input type="datetime-local" name="end_datetime" class="form-control" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($activity['end_datetime'])); ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="manage.php" class="btn btn-secondary btn-cancel">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-update">
                        <i class="fas fa-save me-2"></i>Update Activity
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 