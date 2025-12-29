<?php
require_once 'config.php';
header('Content-Type: application/json');

if (isset($_GET['schedule_id'])) {
    $stmt = $conn->prepare("SELECT available_seats FROM schedules WHERE schedule_id = ?");
    $stmt->execute([$_GET['schedule_id']]);
    $seats = $stmt->fetch();
    echo json_encode(['available_seats' => $seats['available_seats']]);
}
?>

// get_booking_updates.php

