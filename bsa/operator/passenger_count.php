<?php
session_start();
require_once '../config/database.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $passenger_count = $_POST['passenger_count'];
        $trip_id = $_POST['trip_id'];
        
        $stmt = $conn->prepare("UPDATE trips SET total_passengers = ? WHERE trip_id = ?");
        $stmt->execute([$passenger_count, $trip_id]);
        
        $success = "Passenger count updated successfully!";
    } catch(PDOException $e) {
        $error = "Error updating passenger count: " . $e->getMessage();
    }
}

// Get today's trips
$stmt = $conn->prepare("SELECT t.*, b.bus_number 
    FROM trips t 
    JOIN buses b ON t.bus_id = b.bus_id 
    WHERE b.operator_id = ? 
    AND DATE(t.departure_time) = CURDATE()
    ORDER BY t.departure_time");
$stmt->execute([$_SESSION['user_id']]);
$trips = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Passenger Count - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'operator_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Passenger Count Management</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="trips-panel">
                <h3>Today's Trips</h3>
                <?php if(count($trips) > 0): ?>
                    <?php foreach($trips as $trip): ?>
                        <div class="trip-card">
                            <div class="trip-info">
                                <h4>Bus #<?php echo htmlspecialchars($trip['bus_number']); ?></h4>
                                <p>Departure: <?php echo date('H:i', strtotime($trip['departure_time'])); ?></p>
                            </div>
                            <form method="POST" class="count-form">
                                <input type="hidden" name="trip_id" value="<?php echo $trip['trip_id']; ?>">
                                <input type="number" name="passenger_count" 
                                    value="<?php echo $trip['total_passengers']; ?>" 
                                    min="0" required>
                                <button type="submit">Update</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No trips scheduled for today.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html> 