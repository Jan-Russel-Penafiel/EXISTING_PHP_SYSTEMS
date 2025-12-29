<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        
        switch($user['role']) {
            case 'admin':
                header('Location: admin/dashboard.php');
                break;
            case 'applicant':
                header('Location: applicant/dashboard.php');
                break;
            case 'staff':
                header('Location: staff/dashboard.php');
                break;
            case 'head':
                header('Location: head/dashboard.php');
                break;
        }
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Job Application System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p>New applicant? <a href="register.php">Register here</a></p>
    </div>
</body>
</html> 