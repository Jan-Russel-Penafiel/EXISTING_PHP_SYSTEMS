<?php
session_start();
require_once '../config/database.php';



try {
    $stmt = $conn->prepare("SELECT * FROM notifications 
        WHERE passenger_id = ? 
        ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $notifications = $stmt->fetchAll();

    // Mark notifications as read
    $stmt = $conn->prepare("UPDATE notifications 
        SET is_read = 1 
        WHERE passenger_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
} catch(PDOException $e) {
    $error = "Error fetching notifications: " . $e->getMessage();
    $notifications = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'passenger_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Notifications</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="notifications-container">
                <?php if(!empty($notifications)): ?>
                    <?php foreach($notifications as $notification): ?>
                        <div class="notification-card <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>">
                            <div class="notification-header">
                                <span class="date">
                                    <?php echo date('M d, Y H:i', strtotime($notification['created_at'])); ?>
                                </span>
                                <span class="type"><?php echo ucfirst($notification['type']); ?></span>
                            </div>
                            <div class="notification-content">
                                <?php echo htmlspecialchars($notification['message']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-notifications">No notifications found.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html> 