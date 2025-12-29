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

$query = "SELECT * FROM housekeeping_logs";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<h1>Housekeeping Logs Report</h1>";
    echo "<table class='table'>";
    echo "<tr><th>ID</th><th>User ID</th><th>Task</th><th>Room Number</th><th>Time In</th><th>Time Out</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['user_id']}</td><td>{$row['task']}</td><td>{$row['room_number']}</td><td>{$row['time_in']}</td><td>{$row['time_out']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>