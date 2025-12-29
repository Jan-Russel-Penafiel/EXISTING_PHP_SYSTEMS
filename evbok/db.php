<?php
$host = 'localhost';
$user = 'root';
$password = '0922';
$dbname = 'event_booking';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
