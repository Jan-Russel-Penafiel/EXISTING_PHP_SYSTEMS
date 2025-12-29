<?php
session_start();
require_once '../config/database.php';



try {
    // Modified query to check for any trips regardless of date (for debugging)
    $stmt = $conn->prepare("SELECT t.*, b.bus_number 
        FROM trips t 
        JOIN buses b ON t.bus_id = b.bus_id 
        ORDER BY t.departure_time
        LIMIT 10");
    $stmt->execute();
    $schedules = $stmt->fetchAll();
    
    // Add debugging output
    if (empty($schedules)) {
        echo "<!-- Debug: No schedules found in database -->";
        // Optionally check if tables have data
        $checkTrips = $conn->query("SELECT COUNT(*) FROM trips")->fetchColumn();
        $checkBuses = $conn->query("SELECT COUNT(*) FROM buses")->fetchColumn();
        echo "<!-- Debug: Trips count: $checkTrips, Buses count: $checkBuses -->";
    }
} catch(PDOException $e) {
    $error = "Error fetching schedules: " . $e->getMessage();
    $schedules = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Schedule - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'passenger_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Bus Schedule</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="schedule-container">
                <?php
                $currentDate = null;
                foreach($schedules as $schedule):
                    $scheduleDate = date('Y-m-d', strtotime($schedule['departure_time']));
                    if ($scheduleDate !== $currentDate):
                        if ($currentDate !== null) echo '</div>'; // Close previous day's div
                        $currentDate = $scheduleDate;
                ?>
                    <div class="schedule-day">
                        <h3><?php echo date('l, F j', strtotime($scheduleDate)); ?></h3>
                <?php endif; ?>
                
                <div class="schedule-item">
                    <div class="time-info">
                        <div class="departure">
                            <span class="label">Departure:</span>
                            <span class="time"><?php echo date('H:i', strtotime($schedule['departure_time'])); ?></span>
                        </div>
                        <div class="arrival">
                            <span class="label">Arrival:</span>
                            <span class="time"><?php echo date('H:i', strtotime($schedule['arrival_time'])); ?></span>
                        </div>
                    </div>
                    <div class="bus-info">
                        <span class="bus-number">Bus #<?php echo htmlspecialchars($schedule['bus_number']); ?></span>
                        <span class="status <?php echo $schedule['status']; ?>"><?php echo ucfirst($schedule['status']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if ($currentDate !== null) echo '</div>'; // Close last day's div ?>
                
                <?php if(empty($schedules)): ?>
                    <p class="no-schedules">No upcoming schedules available.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html> 