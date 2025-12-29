<?php
require_once '../config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || !isLandlord()) {
    echo 'unauthorized';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'invalid_request';
    exit();
}

$landlord_id = $_SESSION['user_id'];
$tenant_id = isset($_POST['tenant_id']) ? (int)$_POST['tenant_id'] : 0;
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$lease_start = mysqli_real_escape_string($conn, $_POST['lease_start']);
$lease_end = mysqli_real_escape_string($conn, $_POST['lease_end']);

// Verify tenant belongs to landlord's properties
$verify_query = "SELECT t.tenant_id, t.user_id 
                 FROM tenants t
                 JOIN units u ON t.unit_id = u.unit_id
                 JOIN properties p ON u.property_id = p.property_id
                 WHERE t.tenant_id = ? AND p.landlord_id = ?";

$stmt = mysqli_prepare($conn, $verify_query);
mysqli_stmt_bind_param($stmt, "ii", $tenant_id, $landlord_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$tenant = mysqli_fetch_assoc($result)) {
    echo 'unauthorized';
    exit();
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Update user information
    $update_user = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $update_user);
    mysqli_stmt_bind_param($stmt, "ssi", $username, $email, $tenant['user_id']);
    mysqli_stmt_execute($stmt);

    // Update tenant information
    $update_tenant = "UPDATE tenants SET lease_start = ?, lease_end = ? WHERE tenant_id = ?";
    $stmt = mysqli_prepare($conn, $update_tenant);
    mysqli_stmt_bind_param($stmt, "ssi", $lease_start, $lease_end, $tenant_id);
    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);
    echo 'success';
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo 'error';
}
?>