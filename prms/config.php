<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '0922';
$db_name = 'tenantrix';

// Create database connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function isLandlord() {
    return isLoggedIn() && $_SESSION['user_type'] === 'landlord';
}

function isTenant() {
    return isLoggedIn() && $_SESSION['user_type'] === 'tenant';
}

function sendNotification($user_id, $message) {
    global $conn;
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $message = mysqli_real_escape_string($conn, $message);
    
    $query = "INSERT INTO notifications (user_id, message) VALUES ('$user_id', '$message')";
    return mysqli_query($conn, $query);
}
?>