<?php
include("database_connection.php");

// Insert Products
$a = $_POST['id'];
$b = $_POST['name'];
$c = $_POST['code'];
$d = $_POST['quantity'];
$e = $_POST['buying_price'];
$f = $_POST['selling_price'];
$g = $_POST['quantity_alert'];
$h = $_POST['tax'];
$i = $_POST['category_id']; // Make sure this corresponds to an existing category ID
$j = $_POST['unit_status'];

// Check if the category_id exists in the categories table
$check_category_query = "SELECT * FROM categories WHERE id = '$i'";
$check_category_result = mysqli_query($conn, $check_category_query);

if (mysqli_num_rows($check_category_result) > 0) {
    // Category exists, proceed with insertion
    $insert_qry = "INSERT INTO products (id,name,code,quantity,buying_price,
    selling_price,quantity_alert,tax,category_id,unit_status) 
    values ('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j')";
    $insert_result = mysqli_query($conn, $insert_qry);

    if ($insert_result) {
        echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
    } else {
        echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
    }
} else {
    // Category does not exist, show an error message
    echo '<script type="text/javascript">alert("Category with ID '.$i.' does not exist!");document.location.href="insert.php";</script>';
}
?>

<?php
// Insert Orders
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

$customer_check_qry = "SELECT * FROM orders WHERE id = '$b'";
$customer_result = mysqli_query($conn, $customer_check_qry);
if(mysqli_num_rows($customer_result) > 0) {
    $insert_qry = "INSERT INTO Orders (id,customer_id,order_date,order_status,total_products,
    sub_total,vat,total,invoice_no,
    payment_type,cash,exchange,status) 
    values ('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k','$l','$m')";
}
$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
}
?>
<?php
// Insert Order Details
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
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
}
?>
<?php
// Insert Customer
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
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
}
?>
<?php
// Insert Categories
$a = $_POST['id'];
$b = $_POST['name'];
$c = $_POST['description'];
$d = $_POST['status'];

$insert_qry = "INSERT INTO Categories (id,name,description,status) 
values ('$a','$b','$c','$d')";

$insert_result = mysqli_query($conn, $insert_qry);
if($insert_result){
    echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
}else{
    echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
}
?>
