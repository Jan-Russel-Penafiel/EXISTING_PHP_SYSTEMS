<?php
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sytem1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
