<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$conn = new mysqli("localhost", "username", "password", "hotel_management");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_number = $_POST['room_number'];
    $blankets = $_POST['blankets'];
    $pillows = $_POST['pillows'];
    $chairs = $_POST['chairs'];

    $stmt = $conn->prepare("INSERT INTO inventory (room_number, blankets, pillows, chairs) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE blankets=?, pillows=?, chairs=?");
    $stmt->bind_param("iiiiiii", $room_number, $blankets, $pillows, $chairs, $blankets, $pillows, $chairs);
    
    if ($stmt->execute()) {
        echo "Inventory updated successfully.";
    } else {
        echo "Error updating inventory: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>