<?php
include("database_connection.php");

$a = $_POST['id'];
$b = $_POST['name'];
$c = $_POST['code'];
$d = $_POST['quantity'];
$e = $_POST['buying_price'];
$f = $_POST['selling_price'];
$g = $_POST['quantity_alert'];
$h = $_POST['tax'];
$i = $_POST['category_id'];
$j = $_POST['unit_status'];

$insert_qry = "INSERT INTO products (id,name,code,quantity,buying_price,
selling_price,quantity_alert,tax,category_id,
unit_status) 
values ('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j')";

$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location. href="index_products.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location. href="insert_products.php";</script>';
}


?>