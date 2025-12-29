<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_number = $_POST['bus_number'];
    $capacity = $_POST['capacity'];
    
    $stmt = $conn->prepare("INSERT INTO buses (bus_number, capacity) VALUES (?, ?)");
    $stmt->execute([$bus_number, $capacity]);
    
    $_SESSION['success_message'] = "Bus added successfully!";
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Bus - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        <main class="content">
            <header class="dashboard-header">
                <h2><i class="fas fa-bus"></i> Add New Bus</h2>
            </header>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Bus Number:</label>
                        <input type="text" name="bus_number" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Capacity:</label>
                        <input type="number" name="capacity" required>
                    </div>
                    
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-plus"></i> Add Bus
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html> 