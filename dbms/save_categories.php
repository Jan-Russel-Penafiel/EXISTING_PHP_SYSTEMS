<?php
include("database_connection.php");

$a = $_POST['id'];
$b = $_POST['name'];
$c = $_POST['description'];
$d = $_POST['status'];


$insert_qry = "INSERT INTO Categories (id,name,description,status) 
values ('$a','$b','$c','$d')";

$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location. href="index_categories.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location. href="insert_categories.php";</script>';
}

?>