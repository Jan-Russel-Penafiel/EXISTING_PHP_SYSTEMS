<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, email, user_type) 
                           VALUES (?, ?, ?, 'operator')");
    $stmt->execute([$username, $password, $email]);
    
    $_SESSION['success_message'] = "Operator added successfully!";
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Operator - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        <main class="content">
            <header class="dashboard-header">
                <h2><i class="fas fa-user-plus"></i> Add New Operator</h2>
            </header>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-user-plus"></i> Add Operator
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html> 