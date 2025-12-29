<?php
session_start();
include('db_connection.php');

$employee_id = $_SESSION['user']['id'];
$overtime_hours = $_POST['overtime_hours'];

$query = "INSERT INTO overtime (employee_id, overtime_hours, date) VALUES ('$employee_id', '$overtime_hours', CURDATE())";
mysqli_query($conn, $query);
?>

<!-- HTML Form for Overtime Entry -->
<form method="POST">
    <input type="number" name="overtime_hours" required placeholder="Enter Overtime Hours">
    <button type="submit">Submit Overtime</button>
</form>
