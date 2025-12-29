<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Access denied']);
    exit();
}

// Get landlord ID from session
$landlord_id = $_SESSION['user_id'];

// Validate property_id parameter
if (!isset($_GET['property_id']) || !is_numeric($_GET['property_id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid property ID']);
    exit();
}

$property_id = (int)$_GET['property_id'];

// Get property details
$query = "SELECT p.*, 
          (SELECT COUNT(*) FROM units u WHERE u.property_id = p.property_id) as total_units,
          (SELECT COUNT(*) FROM units u WHERE u.property_id = p.property_id AND u.status = 'occupied') as occupied_units
          FROM properties p 
          WHERE p.property_id = '$property_id' AND p.landlord_id = '$landlord_id'";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header('HTTP/1.1 404 Not Found');
    echo json_encode(['error' => 'Property not found']);
    exit();
}

// Return property data as JSON
$property = mysqli_fetch_assoc($result);
header('Content-Type: application/json');
echo json_encode($property);