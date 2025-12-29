<?php
{{ ... }}
require_once 'functions.php';
{{ ... }}
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    // Handle order placement logic here
    // Save order to database
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Order Confirmation</h1>
    <p>Your order has been placed successfully!</p>
</body>
</html>
