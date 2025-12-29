<?php
// register_event.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
}

$conn = new mysqli('localhost', 'root', '', 'event_registration_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch events
$sql = "SELECT * FROM events";
$events = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $user_id = $_SESSION['user_id'];

    // Insert registration
    $sql = "INSERT INTO registrations (user_id, event_id) VALUES ('$user_id', '$event_id')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<form method="POST" action="register_event.php">
    <select name="event_id" required>
        <?php while($event = $events->fetch_assoc()): ?>
            <option value="<?= $event['id'] ?>"><?= $event['name'] ?> - <?= $event['date'] ?></option>
        <?php endwhile; ?>
    </select><br>
    <button type="submit">Register for Event</button>
</form>
