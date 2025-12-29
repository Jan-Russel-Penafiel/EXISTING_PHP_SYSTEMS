<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Dashboard</h2>
    <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
    <a href="staff.php" class="btn btn-info">Staff</a>
    <a href="log.php" class="btn btn-info">Log Tasks</a>
    <a href="inventory.php" class="btn btn-info">Manage Inventory</a>
    <a href="reports.php" class="btn btn-info">Generate Reports</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>