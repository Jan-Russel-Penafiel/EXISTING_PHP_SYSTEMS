<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'operator') {
    header('Location: ../login.php');
    exit();
}

// Handle location update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $latitude = filter_var($_POST['latitude'], FILTER_VALIDATE_FLOAT);
        $longitude = filter_var($_POST['longitude'], FILTER_VALIDATE_FLOAT);
        
        if ($latitude === false || $longitude === false) {
            throw new Exception("Invalid coordinates");
        }

        // Update bus location
        $stmt = $conn->prepare("
            INSERT INTO bus_locations (bus_id, latitude, longitude, timestamp) 
            SELECT b.bus_id, ?, ?, NOW()
            FROM buses b 
            WHERE b.operator_id = ?
        ");
        $stmt->execute([$latitude, $longitude, $_SESSION['user_id']]);
        
        // Notify passengers with active bookings
        $stmt = $conn->prepare("
            INSERT INTO notifications (passenger_id, type, message, created_at)
            SELECT DISTINCT t.passenger_id, 'location_update', 
                CONCAT('Bus #', b.bus_number, ' location updated'), NOW()
            FROM transactions t
            JOIN trips tr ON t.trip_id = tr.trip_id
            JOIN buses b ON tr.bus_id = b.bus_id
            WHERE b.operator_id = ?
            AND tr.departure_time <= NOW()
            AND tr.arrival_time >= NOW()
        ");
        $stmt->execute([$_SESSION['user_id']]);
        
        echo json_encode(['success' => true]);
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit();
}

// Get current bus location - Updated query
$stmt = $conn->prepare("
    SELECT b.*, bl.latitude as current_latitude, bl.longitude as current_longitude 
    FROM buses b 
    LEFT JOIN (
        SELECT * FROM bus_locations 
        WHERE timestamp = (SELECT MAX(timestamp) FROM bus_locations)
    ) bl ON b.bus_id = bl.bus_id 
    WHERE b.operator_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$bus = $stmt->fetch();

// Add CSRF token
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Location - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'operator_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Update Bus Location</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="location-panel">
                <div id="map" style="height: 400px; margin-bottom: 20px;"></div>
                
                <form method="POST" id="locationForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="text" name="latitude" id="latitude" 
                                value="<?php echo $bus['current_latitude'] ?? ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="text" name="longitude" id="longitude" 
                                value="<?php echo $bus['current_longitude'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <button type="submit" id="updateBtn">Update Location</button>
                    <button type="button" onclick="getCurrentLocation()" id="getLocationBtn">Get Current Location</button>
                </form>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        let map = L.map('map').setView([0, 0], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        let marker;

        document.getElementById('locationForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const updateBtn = document.getElementById('updateBtn');
            updateBtn.disabled = true;
            updateBtn.textContent = 'Updating...';

            try {
                const formData = new FormData(this);
                const response = await fetch('update_location.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const lat = formData.get('latitude');
                    const lng = formData.get('longitude');
                    updateMapMarker(lat, lng);
                    alert('Location updated successfully');
                } else {
                    throw new Error(data.error || 'Failed to update location');
                }
            } catch (error) {
                alert(error.message);
            } finally {
                updateBtn.disabled = false;
                updateBtn.textContent = 'Update Location';
            }
        });

        function getCurrentLocation() {
            const getLocationBtn = document.getElementById('getLocationBtn');
            getLocationBtn.disabled = true;
            getLocationBtn.textContent = 'Getting Location...';

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;
                        updateMapMarker(lat, lng);
                        getLocationBtn.disabled = false;
                        getLocationBtn.textContent = 'Get Current Location';
                    },
                    error => {
                        alert('Error getting location: ' + error.message);
                        getLocationBtn.disabled = false;
                        getLocationBtn.textContent = 'Get Current Location';
                    }
                );
            } else {
                alert('Geolocation is not supported by this browser');
                getLocationBtn.disabled = false;
                getLocationBtn.textContent = 'Get Current Location';
            }
        }

        function updateMapMarker(lat, lng) {
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 13);
        }

        // Initialize map with current values if they exist
        <?php if($bus['current_latitude'] && $bus['current_longitude']): ?>
        updateMapMarker(<?php echo $bus['current_latitude']; ?>, <?php echo $bus['current_longitude']; ?>);
        <?php endif; ?>
    </script>
</body>
</html> 