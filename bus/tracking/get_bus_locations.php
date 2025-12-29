<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$sql = "SELECT b.bus_id, b.bus_number, bl.latitude, bl.longitude, bl.last_update 
        FROM buses b 
        JOIN bus_locations bl ON b.bus_id = bl.bus_id 
        WHERE b.status = 'active'";

$result = $conn->query($sql);
$buses = [];

while ($row = $result->fetch_assoc()) {
    $buses[] = $row;
}

echo json_encode($buses); 