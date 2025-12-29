<?php

$host = "localhost";
$user = "root";
$passwd = '0922';
$db_name = 'peñafiel_sales_ordering';


$conn = mysqli_connect ($host, $user, $passwd , $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database successfully connected";
}


