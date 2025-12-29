<?php
session_start();
require_once '../config/database.php';

// Check authentication and authorization
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = trim($_POST['full_name']);
    $department = trim($_POST['department']);
    
    try {
        $conn->beginTransaction();
        
        // Insert into users table
        $stmt = $conn->prepare("
            INSERT INTO users (username, email, password, role) 
            VALUES (:username, :email, :password, 'student')
        ");
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $password
        ]);
        
        $user_id = $conn->lastInsertId();
        
        // Insert into training_profiles table
        $stmt = $conn->prepare("
            INSERT INTO training_profiles (user_id, full_name, department) 
            VALUES (:user_id, :full_name, :department)
        ");
        $stmt->execute([
            ':user_id' => $user_id,
            ':full_name' => $full_name,
            ':department' => $department
        ]);
        
        $conn->commit();
        header("Location: manage.php");
        exit();
        
    } catch (PDOException $e) {
        $conn->rollBack();
        $error = "Error adding student: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Add New Student</title>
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
        
        .btn-submit {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-submit:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-cancel {
            background-color: #95a5a6;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-user-plus me-2"></i>Add New Student
            </h2>
        </div>
        
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control" id="department" name="department" required>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-save me-2"></i>Save Student
                    </button>
                    <a href="manage.php" class="btn btn-secondary btn-cancel ms-2">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 