<?php
// create_event.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); // Redirect to login if not an admin
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input data
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $event_location = $_POST['event_location'];

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'event_registration_system');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert event into the database
    $sql = "INSERT INTO events (name, date, time, location) 
            VALUES ('$event_name', '$event_date', '$event_time', '$event_location')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New event created successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<form method="POST" action="create_event.php">
    <input type="text" name="event_name" placeholder="Event Name" required><br>
    <input type="date" name="event_date" required><br>
    <input type="time" name="event_time" required><br>
    <input type="text" name="event_location" placeholder="Event Location" required><br>
    <button type="submit">Create Event</button>
</form>
