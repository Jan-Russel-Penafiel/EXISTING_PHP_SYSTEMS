<?php
// manage_events.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); // Redirect to login if not an admin
}

$conn = new mysqli('localhost', 'root', '', 'event_registration_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all events
$sql = "SELECT * FROM events";
$events = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_event'])) {
        $event_id = $_POST['event_id'];
        // Delete event
        $delete_sql = "DELETE FROM events WHERE id = '$event_id'";
        $conn->query($delete_sql);
    }
}

?>

<h2>Manage Events</h2>
<table>
    <tr>
        <th>Event Name</th>
        <th>Date</th>
        <th>Time</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>
    <?php while ($event = $events->fetch_assoc()): ?>
        <tr>
            <td><?= $event['name'] ?></td>
            <td><?= $event['date'] ?></td>
            <td><?= $event['time'] ?></td>
            <td><?= $event['location'] ?></td>
            <td>
                <form method="POST" action="manage_events.php">
                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                    <button type="submit" name="delete_event">Delete</button>
                </form>
                <a href="edit_event.php?id=<?= $event['id'] ?>">Edit</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php $conn->close(); ?>
