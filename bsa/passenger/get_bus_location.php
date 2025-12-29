<?php
session_start();
require_once '../config/database.php';

if (!isset($_GET['bus_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Bus ID is required']);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT latitude, longitude, timestamp 
        FROM bus_locations 
        WHERE bus_id = ? 
        ORDER BY timestamp DESC 
        LIMIT 1
    ");
    $stmt->execute([$_GET['bus_id']]);
    $location = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($location) {
        echo json_encode($location);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Location not found']);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?> 