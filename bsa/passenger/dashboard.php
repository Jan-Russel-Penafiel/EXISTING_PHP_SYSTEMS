<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'passenger') {
    header('Location: ../login.php');
    exit();
}

// Fetch upcoming trips and recent transactions
$stmt = $conn->prepare("SELECT t.*, b.bus_number 
    FROM transactions tr 
    JOIN trips t ON tr.trip_id = t.trip_id 
    JOIN buses b ON t.bus_id = b.bus_id 
    WHERE tr.passenger_id = ? 
    ORDER BY t.departure_time DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$recent_trips = $stmt->fetchAll();

// Fetch available buses
$bus_stmt = $conn->prepare("SELECT bus_id, bus_number FROM buses WHERE status = 'active'");
$bus_stmt->execute();
$available_buses = $bus_stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Passenger Dashboard - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
    <script>
    class BusTracker {
        constructor() {
            this.map = null;
            this.marker = null;
            this.trackingInterval = null;
        }

        initMap() {
            this.map = L.map('map').setView([0, 0], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(this.map);
        }

        updateBusLocation(lat, lng) {
            if (this.marker) {
                this.map.removeLayer(this.marker);
            }
            this.marker = L.marker([lat, lng]).addTo(this.map);
            this.map.setView([lat, lng], 15);
        }

        startTracking() {
            const select = document.getElementById('busSelect');
            if (this.trackingInterval) {
                clearInterval(this.trackingInterval);
            }
            this.fetchBusLocation();
            this.trackingInterval = setInterval(() => this.fetchBusLocation(), 30000);
        }

        fetchBusLocation() {
            const select = document.getElementById('busSelect');
            if (!select.value) return;

            fetch(`get_bus_location.php?bus_id=${select.value}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.latitude && data.longitude) {
                        this.updateBusLocation(data.latitude, data.longitude);
                    }
                })
                .catch(error => {
                    console.error('Error fetching bus location:', error);
                });
        }

        stopTracking() {
            if (this.trackingInterval) {
                clearInterval(this.trackingInterval);
                this.trackingInterval = null;
            }
        }
    }

    // Initialize tracker when DOM is loaded
    let tracker;
    document.addEventListener('DOMContentLoaded', () => {
        tracker = new BusTracker();
        tracker.initMap();
        
        // Update the quick track panel functionality
        document.getElementById('busSelect').addEventListener('change', (e) => {
            if (e.target.value) {
                tracker.startTracking();
            } else {
                tracker.stopTracking();
            }
        });
    });
    </script>
</head>
<body>
    <div class="dashboard-container">
    <?php include 'passenger_sidebar.php'; ?>

        <main class="content">
            <header class="dashboard-header">
                <h2>Passenger Dashboard</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="quick-track-panel">
                <h3>Track Your Bus</h3>
                <div class="track-form">
                    <select id="busSelect">
                        <option value="">Select Bus Number</option>
                        <?php foreach ($available_buses as $bus): ?>
                            <option value="<?php echo $bus['bus_id']; ?>">
                                Bus #<?php echo htmlspecialchars($bus['bus_number']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="map" style="height: 300px; margin-top: 20px;"></div>
            </div>

            <div class="dashboard-panels">
                <div class="panel">
                    <h3>Recent Trips</h3>
                    <div class="trips-list">
                        <?php foreach ($recent_trips as $trip): ?>
                        <div class="trip-item">
                            <div class="trip-info">
                                <span class="bus-number">Bus #<?php echo $trip['bus_number']; ?></span>
                                <span class="trip-date"><?php echo date('M d, Y', strtotime($trip['departure_time'])); ?></span>
                            </div>
                            <div class="trip-times">
                                <span>Departure: <?php echo date('H:i', strtotime($trip['departure_time'])); ?></span>
                                <span>Arrival: <?php echo date('H:i', strtotime($trip['arrival_time'])); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="panel">
                    <h3>Notifications</h3>
                    <div class="notifications-list">
                        <!-- Add notifications here -->
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="../js/tracking.js"></script>
</body>
</html> 