let map;
let marker;
let watchId;

function initMap() {
    // Initialize the map centered on a default location
    map = L.map('map').setView([0, 0], 13);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Create a marker (initially hidden)
    marker = L.marker([0, 0]).addTo(map);
    
    // Start tracking if geolocation is available
    if ("geolocation" in navigator) {
        startTracking();
    } else {
        alert("Geolocation is not supported by your browser");
    }
}

function startTracking() {
    watchId = navigator.geolocation.watchPosition(
        updateLocation,
        handleLocationError,
        {
            enableHighAccuracy: true,
            maximumAge: 30000,
            timeout: 27000
        }
    );
}

function updateLocation(position) {
    const latitude = position.coords.latitude;
    const longitude = position.coords.longitude;
    
    // Update marker position and center map
    marker.setLatLng([latitude, longitude]);
    map.setView([latitude, longitude], 13);
    
    // Send location to server
    fetch('update_location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `latitude=${latitude}&longitude=${longitude}`
    })
    .catch(error => console.error('Error updating location:', error));
}

function handleLocationError(error) {
    console.error('Error getting location:', error);
}

// Initialize map when the page loads
document.addEventListener('DOMContentLoaded', initMap);

// Clean up when the page is unloaded
window.addEventListener('unload', () => {
    if (watchId) {
        navigator.geolocation.clearWatch(watchId);
    }
}); 