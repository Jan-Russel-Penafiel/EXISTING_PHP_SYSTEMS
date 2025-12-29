<?php

$host = "localhost";
$user = "root";
$passwd = '0922';
$db_name = 'peñafiel_sales_ordering';


$conn = mysqli_connect ($host, $user, $passwd , $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


