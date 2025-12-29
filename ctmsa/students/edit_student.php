<?php
session_start();
require_once '../config/database.php';

// Check authentication and authorization
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

// Get student ID from URL
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id === 0) {
    header("Location: manage.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $department = trim($_POST['department']);
    
    try {
        $conn->beginTransaction();
        
        // Update users table
        $stmt = $conn->prepare("
            UPDATE users 
            SET username = ?, email = ?
            WHERE user_id = ?
        ");
        $stmt->execute([$username, $email, $student_id]);
        
        // Update or insert training_profiles
        $stmt = $conn->prepare("
            INSERT INTO training_profiles (user_id, full_name, department)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
            full_name = VALUES(full_name),
            department = VALUES(department)
        ");
        $stmt->execute([$student_id, $full_name, $department]);
        
        $conn->commit();
        $_SESSION['success_message'] = "Student information updated successfully.";
        header("Location: manage.php");
        exit();
        
    } catch (PDOException $e) {
        $conn->rollBack();
        $error_message = "Error updating student information.";
    }
}

// Fetch student data
$stmt = $conn->prepare("
    SELECT u.*, tp.full_name, tp.department 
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Edit Student</title>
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
            padding: 0.5rem 1.5rem;
        }
        
        .btn-update:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-cancel {
            background-color: #95a5a6;
            border: none;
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
                <i class="fas fa-user-edit me-2"></i>Edit Student Information
            </h2>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo htmlspecialchars($student['username']); ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($student['email']); ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-id-card me-2"></i>Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($student['full_name'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-building me-2"></i>Department</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                        <input type="text" class="form-control" id="department" name="department" 
                               value="<?php echo htmlspecialchars($student['department'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="manage.php" class="btn btn-secondary btn-cancel">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-update">
                        <i class="fas fa-save me-2"></i>Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 