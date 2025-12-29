<?php
// dashboard.php (Admin Dashboard)
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); // Redirect to login if not logged in or not an admin
}

$conn = new mysqli('localhost', 'root', '0922', 'event_registration_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all students and their event registrations
$sql = "SELECT users.id, users.email, events.name AS event_name, registrations.registered_at 
        FROM users
        JOIN registrations ON users.id = registrations.user_id
        JOIN events ON registrations.event_id = events.id
        WHERE users.role = 'student'";
$students = $conn->query($sql);

?>

<h2>Student Registrations</h2>
<table>
    <tr>
        <th>Email</th>
        <th>Event Name</th>
        <th>Registration Date</th>
    </tr>
    <?php while ($student = $students->fetch_assoc()): ?>
        <tr>
            <td><?= $student['email'] ?></td>
            <td><?= $student['event_name'] ?></td>
            <td><?= $student['registered_at'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php $conn->close(); ?>
