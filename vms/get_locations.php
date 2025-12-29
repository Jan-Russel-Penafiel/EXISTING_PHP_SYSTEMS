<?php
require_once 'config/db_connect.php';

$sql = "SELECT v.id as visitor_id, v.name, vl.latitude, vl.longitude, vl.location_name, vl.timestamp 
        FROM visitors v 
        JOIN visitor_locations vl ON v.id = vl.visitor_id 
        WHERE v.status = 1 
        AND vl.timestamp = (
            SELECT MAX(timestamp) 
            FROM visitor_locations 
            WHERE visitor_id = v.id
        )";

$result = mysqli_query($conn, $sql);
$locations = [];

while ($row = mysqli_fetch_assoc($result)) {
    $locations[] = $row;
}

header('Content-Type: application/json');
echo json_encode($locations);