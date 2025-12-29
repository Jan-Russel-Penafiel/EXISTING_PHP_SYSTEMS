<?php
session_start();
// Add security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");

require_once '../config/database.php';



// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch operator details if username is not in session
if (!isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT username FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $_SESSION['username'] = $user['username'] ?? 'Operator';
}

// Modified query to safely handle cases where no bus is assigned
try {
    $stmt = $conn->prepare("SELECT b.bus_id, b.bus_number, b.current_status, 
        t.departure_time, t.arrival_time, t.total_passengers 
        FROM users u 
        LEFT JOIN buses b ON u.user_id = b.operator_id 
        LEFT JOIN trips t ON b.bus_id = t.bus_id AND DATE(t.departure_time) = CURDATE()
        WHERE u.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $bus_info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$bus_info) {
        $bus_info = [];
    }
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $error = "An error occurred while fetching bus information. Please try again later.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Operator Dashboard - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
</head>
<body>
    <div class="dashboard-container">
    <?php include 'operator_sidebar.php'; ?>


        <main class="content">
            <header class="dashboard-header">
                <h2>Bus Operation Panel</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="bus-info-panel">
                <h3>Current Bus Details</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Bus Number:</label>
                        <span><?php echo $bus_info['bus_number'] ?? 'Not Assigned'; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Status:</label>
                        <span class="status-badge <?php echo strtolower($bus_info['current_status'] ?? 'inactive'); ?>">
                            <?php echo $bus_info['current_status'] ?? 'Inactive'; ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="operation-panel">
                <h3>Trip Management</h3>
                <form method="POST" action="update_trip.php" id="tripForm" onsubmit="return validateTripTimes()">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Passenger Count</label>
                            <input type="number" name="passenger_count" min="0" max="999" 
                                value="<?php echo htmlspecialchars($bus_info['total_passengers'] ?? '0'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Departure Time</label>
                            <input type="datetime-local" name="departure_time" id="departure_time"
                                value="<?php echo htmlspecialchars($bus_info['departure_time'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Arrival Time</label>
                            <input type="datetime-local" name="arrival_time" id="arrival_time"
                                value="<?php echo htmlspecialchars($bus_info['arrival_time'] ?? ''); ?>">
                        </div>
                    </div>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="error-message"><?php echo htmlspecialchars(urldecode($_GET['error'])); ?></div>
                    <?php endif; ?>
                    <button type="submit">Update Trip Details</button>
                </form>
            </div>

            <div class="map-container">
                <h3>Live Location</h3>
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>
        </main>
    </div>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="../js/tracking.js"></script>
    <script>
    function validateTripTimes() {
        const departureTime = new Date(document.getElementById('departure_time').value);
        const arrivalTime = new Date(document.getElementById('arrival_time').value);
        
        if (arrivalTime <= departureTime) {
            alert('Arrival time must be after departure time');
            return false;
        }
        return true;
    }
    </script>
</body>
</html> 