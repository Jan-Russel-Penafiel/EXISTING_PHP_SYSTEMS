<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: events.php");
    exit();
}

$event_id = $_GET['id'];

// Delete event
$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
try {
    $stmt->execute([$event_id]);
    $_SESSION['success'] = "Event deleted successfully!";
} catch(PDOException $e) {
    $_SESSION['error'] = "Failed to delete event. Please try again.";
}

header("Location: events.php");
exit();
?> 