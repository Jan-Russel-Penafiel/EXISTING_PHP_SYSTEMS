<?php
require_once 'config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitor_id = mysqli_real_escape_string($conn, $_POST['visitor_id']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $location_name = mysqli_real_escape_string($conn, $_POST['location_name']);
    
    $sql = "INSERT INTO visitor_locations (visitor_id, latitude, longitude, location_name) 
            VALUES ('$visitor_id', '$latitude', '$longitude', '$location_name')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} 