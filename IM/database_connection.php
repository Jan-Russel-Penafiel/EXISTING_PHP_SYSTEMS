<?php

$host = "localhost";
$user = "root";
$passwd = '0922';
$db_name = 'ehrdb';


$conn = mysqli_connect ($host, $user, $passwd , $db_name);
// database_connection.php
$conn = mysqli_connect('localhost', 'root', '0922', database: 'ehrdb');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}



