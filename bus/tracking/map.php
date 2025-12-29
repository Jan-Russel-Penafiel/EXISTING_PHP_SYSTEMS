<?php
session_start();
require_once '../config/database.php';

// Get API key from config
$google_maps_api_key = 'YOUR_GOOGLE_MAPS_API_KEY';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Tracking Map</title>
    <style>
        #map { height: 600px; width: 100%; }
        .bus-info { padding: 10px; }
    </style>
</head>
<body>
    <div id="map"></div>
    <script>
        let map;
        let markers = {};

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: YOUR_DEFAULT_LAT, lng: YOUR_DEFAULT_LNG},
                zoom: 12
            });
            
            // Start real-time updates
            updateBusLocations();
        }

        function updateBusLocations() {
            fetch('get_bus_locations.php')
                .then(response => response.json())
                .then(buses => {
                    buses.forEach(bus => {
                        updateBusMarker(bus);
                    });
                });
            
            // Update every 10 seconds
            setTimeout(updateBusLocations, 10000);
        }

        function updateBusMarker(bus) {
            const position = {lat: parseFloat(bus.latitude), lng: parseFloat(bus.longitude)};
            
            if (markers[bus.bus_id]) {
                markers[bus.bus_id].setPosition(position);
            } else {
                markers[bus.bus_id] = new google.maps.Marker({
                    position: position,
                    map: map,
                    title: `Bus ${bus.bus_number}`,
                    icon: '../assets/images/bus-icon.png'
                });
            }
        }
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=<?php echo $google_maps_api_key; ?>&callback=initMap">
    </script>
</body>
</html> 