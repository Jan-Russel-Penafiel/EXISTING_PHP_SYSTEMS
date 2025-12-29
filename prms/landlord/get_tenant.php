<?php
require_once '../config.php';

// Set header to return JSON
header('Content-Type: application/json');

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

$landlord_id = $_SESSION['user_id'];
$tenant_id = isset($_GET['tenant_id']) ? (int)$_GET['tenant_id'] : 0;

if (!$tenant_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid tenant ID']);
    exit();
}

// Prepare the query to get tenant details
$query = "SELECT t.tenant_id, t.user_id, t.unit_id, 
          DATE_FORMAT(t.lease_start, '%Y-%m-%d') as lease_start,
          DATE_FORMAT(t.lease_end, '%Y-%m-%d') as lease_end,
          t.access_code, u.username, u.email, un.unit_number,
          p.property_name, p.property_id
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE t.tenant_id = ? AND p.landlord_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $tenant_id, $landlord_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($tenant = mysqli_fetch_assoc($result)) {
    // Get all available units for this landlord (including the current tenant's unit)
    $units_query = "SELECT u.unit_id, u.unit_number, p.property_name 
                   FROM units u
                   JOIN properties p ON u.property_id = p.property_id
                   WHERE p.landlord_id = ? 
                   AND (u.status = 'vacant' OR u.unit_id = ?)
                   ORDER BY p.property_name, u.unit_number";
    
    $stmt = mysqli_prepare($conn, $units_query);
    mysqli_stmt_bind_param($stmt, "ii", $landlord_id, $tenant['unit_id']);
    mysqli_stmt_execute($stmt);
    $units_result = mysqli_stmt_get_result($stmt);
    
    $available_units = [];
    while ($unit = mysqli_fetch_assoc($units_result)) {
        $available_units[] = [
            'unit_id' => $unit['unit_id'],
            'label' => $unit['property_name'] . ' - Unit ' . $unit['unit_number']
        ];
    }
    
    // Add available units to the response
    $tenant['available_units'] = $available_units;
    
    echo json_encode($tenant);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Tenant not found']);
}