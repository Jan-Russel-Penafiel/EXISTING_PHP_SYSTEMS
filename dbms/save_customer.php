<?php
include("database_connection.php");

$a = $_POST['id'];
$b = $_POST['name'];
$c = $_POST['email'];
$d = $_POST['phone'];
$e = $_POST['address'];
$f = $_POST['status'];

$insert_qry = "INSERT INTO customer (id,name,email,phone,address,status) 
values ('$a','$b','$c','$d','$e','$f')";

$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location. href="index_customer.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location. href="insert_customer.php";</script>';
}

?>