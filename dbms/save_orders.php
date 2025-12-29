<?php
include("database_connection.php");

$a = $_POST['id'];
$b = $_POST['customer_id'];
$c = $_POST['order_date'];
$d = $_POST['order_status'];
$e = $_POST['total_products'];
$f = $_POST['sub_total'];
$g = $_POST['vat'];
$h = $_POST['total'];
$i = $_POST['invoice_no'];
$j = $_POST['payment_type'];
$k = $_POST['cash'];
$l = $_POST['exchange'];
$m = $_POST['status'];

// Check if the customer_id exists in the customer table
$customer_check_qry = "SELECT * FROM customer WHERE id = '$b'";
$customer_result = mysqli_query($conn, $customer_check_qry);
if(mysqli_num_rows($customer_result) > 0) {
    // Customer exists, proceed with the insertion
    $insert_qry = "INSERT INTO Orders (id,customer_id,order_date,order_status,total_products,
    sub_total,vat,total,invoice_no,
    payment_type,cash,exchange,status) 
    values ('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k','$l','$m')";

    $insert_result = mysqli_query($conn, $insert_qry);
    if($insert_result){
        echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index_orders.php";</script>';
    } else {
        echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert_orders.php";</script>';
    }
} else {
    // Customer does not exist, handle this case accordingly
    echo '<script type="text/javascript">alert("Customer with ID '.$b.' does not exist!");document.location.href="insert_orders.php";</script>';
}
?>
