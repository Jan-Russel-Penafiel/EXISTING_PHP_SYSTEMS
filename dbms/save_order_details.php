<?php
include("database_connection.php");

$a = $_POST['id'];
$b = $_POST['order_id'];
$c = $_POST['products_id'];
$d = $_POST['quantity'];
$e = $_POST['unitcost'];
$f = $_POST['total'];
$g = $_POST['status'];


$insert_qry = "INSERT INTO order_details (id,order_id,products_id,quantity,unitcost,
total,status) 
values ('$a','$b','$c','$d','$e','$f','$g')";

$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location. href="index_order_details.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location. href="insert_order_details.php";</script>';
}

?>