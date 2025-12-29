<?php
session_start();
require_once '../config/database.php';



// Get weekly schedule (modified query to work without routes table)
try {
    $stmt = $conn->prepare("SELECT t.*, b.bus_number 
        FROM trips t 
        JOIN buses b ON t.bus_id = b.bus_id 
        WHERE b.operator_id = ? 
        AND t.departure_time BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)
        ORDER BY t.departure_time");
    $stmt->execute([$_SESSION['user_id']]);
    $schedule = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching schedule: " . $e->getMessage();
    $schedule = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'operator_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Weekly Schedule</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="schedule-panel">
                <?php
                $currentDate = null;
                foreach($schedule as $trip):
                    $tripDate = date('Y-m-d', strtotime($trip['departure_time']));
                    if ($tripDate !== $currentDate):
                        if ($currentDate !== null) echo '</div>'; // Close previous day's div
                        $currentDate = $tripDate;
                ?>
                    <div class="schedule-day">
                        <h3><?php echo date('l, F j', strtotime($tripDate)); ?></h3>
                <?php endif; ?>
                
                <div class="schedule-item">
                    <div class="time-info">
                        <span class="departure">
                            <?php echo date('H:i', strtotime($trip['departure_time'])); ?>
                        </span>
                        <span class="arrival">
                            <?php echo date('H:i', strtotime($trip['arrival_time'])); ?>
                        </span>
                    </div>
                    <div class="trip-details">
                        <h4>Bus #<?php echo htmlspecialchars($trip['bus_number']); ?></h4>
                        <p>Status: 
                            <span class="status-badge <?php echo $trip['status']; ?>">
                                <?php echo ucfirst($trip['status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if ($currentDate !== null) echo '</div>'; // Close last day's div ?>
                
                <?php if(empty($schedule)): ?>
                    <p class="no-schedule">No upcoming trips scheduled.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html> 