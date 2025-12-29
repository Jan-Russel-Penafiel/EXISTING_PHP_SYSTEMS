<?php
require_once 'config/db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle AJAX location updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_location'])) {
    $visitor_id = mysqli_real_escape_string($conn, $_POST['visitor_id']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    
    $sql = "INSERT INTO visitor_locations (visitor_id, latitude, longitude) 
            VALUES ('$visitor_id', '$latitude', '$longitude')";
    mysqli_query($conn, $sql);
    exit();
}

// Get active visitors
$sql = "SELECT * FROM visitors WHERE status = 1";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Tracking - VMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        #map {
            height: 600px;
            width: 100%;
            margin: 20px 0;
        }
        .visitor-list {
            margin-bottom: 20px;
        }
        .visitor-item {
            padding: 10px;
            background: #f4f4f4;
            margin: 5px 0;
            border-radius: 4px;
        }
        .tracking-container {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="tracking-container">
        <h2>Visitor Tracking</h2>
        <a href="dashboard.php" style="float: right;">Back to Dashboard</a>
        
        <div class="visitor-list">
            <h3>Active Visitors</h3>
            <?php while ($visitor = mysqli_fetch_assoc($result)): ?>
                <div class="visitor-item">
                    <strong><?php echo htmlspecialchars($visitor['name']); ?></strong>
                    (<?php echo htmlspecialchars($visitor['email']); ?>)
                </div>
            <?php endwhile; ?>
        </div>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize map centered on Philippines
        const map = L.map('map', {
            minZoom: 5.9,  // Restrict minimum zoom level
            maxZoom: 18  // Maximum zoom level
        }).setView([12.8797, 121.7740], 6); // Philippines center coordinates

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Set bounds for Philippines
        const southWest = L.latLng(4.2158, 114.0952);  // Bottom-left corner
        const northEast = L.latLng(21.3891, 126.6040); // Top-right corner
        const bounds = L.latLngBounds(southWest, northEast);

        // Restrict the map view to Philippines bounds
        map.setMaxBounds(bounds);
        map.on('drag', function() {
            map.panInsideBounds(bounds, { animate: false });
        });

        const markers = {};

        // Function to update visitor locations
        function updateLocations() {
            fetch('get_locations.php')
                .then(response => response.json())
                .then(visitors => {
                    visitors.forEach(visitor => {
                        if (!markers[visitor.visitor_id]) {
                            markers[visitor.visitor_id] = L.marker([visitor.latitude, visitor.longitude])
                                .bindPopup(`
                                    <strong>${visitor.name}</strong><br>
                                    Location: ${visitor.location_name}<br>
                                    Last updated: ${new Date(visitor.timestamp).toLocaleString()}
                                `)
                                .addTo(map);
                        } else {
                            markers[visitor.visitor_id].setLatLng([visitor.latitude, visitor.longitude])
                                .setPopupContent(`
                                    <strong>${visitor.name}</strong><br>
                                    Location: ${visitor.location_name}<br>
                                    Last updated: ${new Date(visitor.timestamp).toLocaleString()}
                                `);
                        }
                    });
                });
        }

        // Update locations every 10 seconds
        setInterval(updateLocations, 10000);
        updateLocations();
    </script>
</body>
</html> 