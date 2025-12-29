<?php
// attendance.php
$registration_id = $_GET['registration_id'];

$conn = new mysqli('localhost', 'root', '0922', 'event_registration_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert attendance record
$sql = "INSERT INTO attendance (registration_id) VALUES ('$registration_id')";

if ($conn->query($sql) === TRUE) {
    echo "Attendance marked!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
