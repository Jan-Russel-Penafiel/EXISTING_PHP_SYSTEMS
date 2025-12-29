<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header('Location: login_client.php');
    exit();
}

// Check if booking ID is provided
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No booking specified";
    header('Location: my_bookings.php');
    exit();
}

$booking_id = $_GET['id'];

// Verify the booking belongs to the logged-in user
$stmt = $conn->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    $_SESSION['error'] = "Invalid booking or unauthorized access";
    header('Location: my_bookings.php');
    exit();
}

// Don't allow deletion of completed bookings
if ($booking['status'] == 'completed') {
    $_SESSION['error'] = "Cannot delete completed bookings";
    header('Location: my_bookings.php');
    exit();
}

// Delete the booking
try {
    $stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    
    $_SESSION['success'] = "Booking successfully deleted";
} catch (PDOException $e) {
    $_SESSION['error'] = "Error deleting booking";
}

header('Location: my_bookings.php');
exit();
