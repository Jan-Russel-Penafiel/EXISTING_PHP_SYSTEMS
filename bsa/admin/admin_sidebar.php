<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="sidebar">
    <div class="profile-section">
        <h3>Administrator</h3>
        <p><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></p>
    </div>
    <ul>
        <li>
            <a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        
        <li>
            <a href="manage_buses.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_buses.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-bus"></i> Manage Buses
            </a>
        </li>
        
        <li>
            <a href="manage_users.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-users"></i> Manage Users
            </a>
        </li>
        
        <li>
            <a href="manage_routes.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_routes.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-route"></i> Manage Routes
            </a>
        </li>
        
        <li>
            <a href="reports.php" <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        
        <li>
            <a href="settings.php" <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        
        <li>
            <a href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<style>
.sidebar {
    width: 250px;
    background: #2c3e50;
    color: white;
    padding: 20px;
    min-height: 100vh;
}

.profile-section {
    text-align: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #34495e;
    margin-bottom: 20px;
}

.profile-section h3 {
    margin-bottom: 10px;
    color: #ecf0f1;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 10px;
}

.sidebar ul li a {
    color: #ecf0f1;
    text-decoration: none;
    display: flex;
    align-items: center;
    padding: 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #34495e;
    transform: translateX(5px);
}

.sidebar ul li a i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        min-height: auto;
    }
    
    .dashboard-container {
        flex-direction: column;
    }
}
</style>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 