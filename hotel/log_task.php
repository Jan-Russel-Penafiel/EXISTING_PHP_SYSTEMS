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
    $user_id = $_SESSION['user_id'];
    $task = $_POST['task'];
    $room_number = $_POST['room_number'];
    $time_in = $_POST['time_in'];
    $time_out = $_POST['time_out'];

    $stmt = $conn->prepare("INSERT INTO housekeeping_logs (user_id, task, room_number, time_in, time_out) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $task, $room_number, $time_in, $time_out);
    
    if ($stmt->execute()) {
        echo "Task logged successfully.";
    } else {
        echo "Error logging task: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>