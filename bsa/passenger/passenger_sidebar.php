<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'passenger') {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="sidebar">
    <div class="profile-section">
        <h3>Passenger</h3>
        <p><?php echo htmlspecialchars($_SESSION['username'] ?? 'Passenger'); ?></p>
    </div>
    <ul>
        <li>
            <a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        
        <li>
            <a href="view_schedule.php" <?php echo basename($_SERVER['PHP_SELF']) == 'view_schedule.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-calendar-alt"></i> Bus Schedule
            </a>
        </li>
        
      
        
        <li>
            <a href="transactions.php" <?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-receipt"></i> My Transactions
            </a>
        </li>
        
        <li>
            <a href="notifications.php" <?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'class="active"' : ''; ?>>
                <i class="fas fa-bell"></i> Notifications
                <?php
                // Display notification count if there are unread notifications
                try {
                    $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE passenger_id = ? AND is_read = 0");
                    $stmt->execute([$_SESSION['user_id']]);
                    $unread_count = $stmt->fetchColumn();
                    if ($unread_count > 0) {
                        echo "<span class='notification-badge'>$unread_count</span>";
                    }
                } catch(PDOException $e) {
                    // Silently fail if there's an error
                }
                ?>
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
    display: flex;
    align-items: center;
    padding: 10px;
    border-radius: 5px;
    transition: background 0.3s;
    position: relative;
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

.notification-badge {
    background: #ff4444;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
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