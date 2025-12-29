<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'operator') {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="sidebar">
    <div class="profile-section">
        <h3>Bus Operator</h3>
        <p><?php echo htmlspecialchars($_SESSION['username'] ?? 'Operator'); ?></p>
    </div>
    <ul>
        <li><a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-home"></i> Dashboard
        </a></li>
        
        <li><a href="update_location.php" <?php echo basename($_SERVER['PHP_SELF']) == 'update_location.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-map-marker-alt"></i> Update Location
        </a></li>
        
        <li><a href="passenger_count.php" <?php echo basename($_SERVER['PHP_SELF']) == 'passenger_count.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-users"></i> Passenger Count
        </a></li>
        
        <li><a href="schedule.php" <?php echo basename($_SERVER['PHP_SELF']) == 'schedule.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-calendar"></i> Schedule
        </a></li>
        
        <li><a href="../logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a></li>
    </ul>
</nav>

<style>
.sidebar {
    width: 250px;
    background: #333;
    color: white;
    padding: 20px;
    min-height: 100vh;
}

.profile-section {
    text-align: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #444;
    margin-bottom: 20px;
}

.profile-section h3 {
    margin-bottom: 10px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 10px;
}

.sidebar ul li a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 10px;
    border-radius: 5px;
    transition: background 0.3s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #444;
}

.sidebar ul li a i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}
</style>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 