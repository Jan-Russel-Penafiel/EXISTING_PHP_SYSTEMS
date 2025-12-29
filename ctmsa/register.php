<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $password, $email, $role]);
    
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - New User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .registration-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .system-title {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-label {
            font-weight: 500;
            color: #34495e;
        }
        .btn-register {
            width: 100%;
            padding: 12px;
            font-weight: 500;
            background-color: #2c3e50;
            border: none;
        }
        .btn-register:hover {
            background-color: #34495e;
        }
        .logo-section {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo-icon {
            font-size: 40px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="registration-container">
            <div class="logo-section">
                <i class="fas fa-graduation-cap logo-icon"></i>
            </div>
            <h2 class="system-title">Corporate Training Management System</h2>
            <h4 class="text-center mb-4">New User Registration</h4>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-user-tag me-2"></i>Role</label>
                    <select name="role" class="form-control" required>
                    <option value="student">Student</option>
                    <option value="staff">Staff</option>
                    <option value="manager">Manager</option>
                </select>
                </div>
                <button type="submit" class="btn btn-primary btn-register">Create Account</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">Already have an account? Sign in</a>
            </div>
        </div>
    </div>
</body>
</html> 