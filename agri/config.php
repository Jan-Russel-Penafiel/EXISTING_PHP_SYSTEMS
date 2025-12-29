<?php
// Database connection configuration
$host = "localhost";
$username = "root";
$password = "0922";
$dbname = "agriculture";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
