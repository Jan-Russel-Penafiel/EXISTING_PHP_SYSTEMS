<?php
require_once 'config/db_connect.php';

// Verify visitor authentication (you should implement proper authentication)
session_start();
if (!isset($_SESSION['visitor_id'])) {
    header("Location: index.php");
    exit();
}

$visitor_id = $_SESSION['visitor_id'];
$sql = "SELECT * FROM visitors WHERE id = '$visitor_id'";
$result = mysqli_query($conn, $sql);
$visitor = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Location Sharing - VMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .location-container {
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .status-indicator {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            text-align: center;
        }
        .status-active {
            background-color: #4CAF50;
            color: white;
        }
        .status-inactive {
            background-color: #f44336;
            color: white;
        }
        .toggle-tracking {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 0;
        }
        .toggle-tracking.stop {
            background-color: #f44336;
        }
        #locationName {
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="location-container">
        <h2>Location Sharing</h2>
        <p>Welcome, <?php echo htmlspecialchars($visitor['name']); ?></p>
        
        <div id="statusIndicator" class="status-indicator status-inactive">
            Location sharing is inactive
        </div>

        <button id="toggleTracking" class="toggle-tracking">
            Start Sharing Location
        </button>

        <div id="locationInfo">
            <p>Last update: <span id="lastUpdate">Never</span></p>
            <p>Current coordinates: <span id="coordinates">Not available</span></p>
            <p>Location: <span id="locationName">Not available</span></p>
        </div>
    </div>

    <script>
        let isTracking = false;
        let trackingInterval;
        const visitor_id = <?php echo $visitor_id; ?>;

        async function getLocationName(latitude, longitude) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`);
                const data = await response.json();
                return data.display_name;
            } catch (error) {
                console.error('Error getting location name:', error);
                return 'Location name unavailable';
            }
        }

        async function updateLocation(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            
            // Get location name
            const locationName = await getLocationName(latitude, longitude);
            
            fetch('update_location.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `visitor_id=${visitor_id}&latitude=${latitude}&longitude=${longitude}&location_name=${encodeURIComponent(locationName)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString();
                    document.getElementById('coordinates').textContent = `${latitude}, ${longitude}`;
                    document.getElementById('locationName').textContent = locationName;
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function handleLocationError(error) {
            console.error('Error:', error);
            stopTracking();
            alert('Unable to access location. Please enable location services and try again.');
        }

        function startTracking() {
            if ("geolocation" in navigator) {
                isTracking = true;
                document.getElementById('statusIndicator').className = 'status-indicator status-active';
                document.getElementById('statusIndicator').textContent = 'Location sharing is active';
                document.getElementById('toggleTracking').textContent = 'Stop Sharing Location';
                document.getElementById('toggleTracking').className = 'toggle-tracking stop';

                // Get initial location
                navigator.geolocation.getCurrentPosition(updateLocation, handleLocationError);

                // Set up periodic updates
                trackingInterval = setInterval(() => {
                    navigator.geolocation.getCurrentPosition(updateLocation, handleLocationError);
                }, 30000); // Update every 30 seconds
            } else {
                alert('Geolocation is not supported by your browser');
            }
        }

        function stopTracking() {
            isTracking = false;
            clearInterval(trackingInterval);
            document.getElementById('statusIndicator').className = 'status-indicator status-inactive';
            document.getElementById('statusIndicator').textContent = 'Location sharing is inactive';
            document.getElementById('toggleTracking').textContent = 'Start Sharing Location';
            document.getElementById('toggleTracking').className = 'toggle-tracking';
        }

        document.getElementById('toggleTracking').addEventListener('click', () => {
            if (isTracking) {
                stopTracking();
            } else {
                startTracking();
            }
        });
    </script>
</body>
</html> 