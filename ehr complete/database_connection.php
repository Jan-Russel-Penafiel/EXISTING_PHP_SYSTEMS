<?php

$host = "localhost";
$user = "root";
$passwd = '';
$db_name = 'ehrdb';


$conn = mysqli_connect ($host, $user, $passwd , $db_name);
// database_connection.php
$conn = mysqli_connect('localhost', 'root', '', database: 'ehrdb');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
