<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
            width: 100%;
        }
        .btn-danger {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Edit Record</h1>

    <?php
    include("database_connection.php");

    if (isset($_GET['entity']) && isset($_GET['id'])) {
        $entity = $_GET['entity'];
        $id = $_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle form submission and update the record in the database
            switch ($entity) {
                case 'products':
                    // Update products table
                    $name = $_POST['name'];
                    $code = $_POST['code'];
                    $quantity = $_POST['quantity'];
                    $buying_price = $_POST['buying_price'];
                    $selling_price = $_POST['selling_price'];
                    $quantity_alert = $_POST['quantity_alert'];
                    $tax = $_POST['tax'];
                    $category_id = $_POST['category_id'];
                    $unit_status = $_POST['unit_status'];

                    $updateQuery = "UPDATE products SET 
                                    name='$name', 
                                    code='$code', 
                                    quantity='$quantity', 
                                    buying_price='$buying_price', 
                                    selling_price='$selling_price', 
                                    quantity_alert='$quantity_alert', 
                                    tax='$tax', 
                                    category_id='$category_id', 
                                    unit_status='$unit_status' 
                                    WHERE id='$id'";

                    break;

                case 'orders':
                    // Update orders table
                    $customer_id = $_POST['customer_id'];
                    $order_date = $_POST['order_date'];
                    $order_status = $_POST['order_status'];
                    $total_products = $_POST['total_products'];
                    $sub_total = $_POST['sub_total'];
                    $vat = $_POST['vat'];
                    $total = $_POST['total'];
                    $invoice_no = $_POST['invoice_no'];
                    $payment_type = $_POST['payment_type'];
                    $cash = $_POST['cash'];
                    $exchange = $_POST['exchange'];
                    $status = $_POST['status'];

                    $updateQuery = "UPDATE orders SET 
                                    customer_id='$customer_id', 
                                    order_date='$order_date', 
                                    order_status='$order_status', 
                                    total_products='$total_products', 
                                    sub_total='$sub_total', 
                                    vat='$vat', 
                                    total='$total', 
                                    invoice_no='$invoice_no', 
                                    payment_type='$payment_type', 
                                    cash='$cash', 
                                    exchange='$exchange', 
                                    status='$status' 
                                    WHERE id='$id'";

                    break;

                case 'order_details':
                    // Update order_details table
                    $order_id = $_POST['order_id'];
                    $products_id = $_POST['products_id'];
                    $quantity = $_POST['quantity'];
                    $unitcost = $_POST['unitcost'];
                    $total = $_POST['total'];
                    $status = $_POST['status'];

                    $updateQuery = "UPDATE order_details SET 
                                    order_id='$order_id', 
                                    products_id='$products_id', 
                                    quantity='$quantity', 
                                    unitcost='$unitcost', 
                                    total='$total', 
                                    status='$status' 
                                    WHERE id='$id'";

                    break;

              
                 case 'customer': 
                
                $name = $_POST['name'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $address = $_POST['address'];
                $status = $_POST['status'];

                $updateQuery = "UPDATE customer SET 
                                name='$name', 
                                email='$email', 
                                phone='$phone', 
                                address='$address', 
                                status='$status' 
                                WHERE id='$id'";

                break;

                case 'categories':
                    // Update categories table
                    $name = $_POST['name'];
                    $description = $_POST['description'];
                    $status = $_POST['status'];

                    $updateQuery = "UPDATE categories SET 
                                    name='$name', 
                                    description='$description', 
                                    status='$status' 
                                    WHERE id='$id'";

                    break;
            }

            if (mysqli_query($conn, $updateQuery)) {
                echo "<p>Record updated successfully.</p>";
            
            } else {
                echo "<p>Error updating record: " . mysqli_error($conn) . "</p>";
            }
        } else {
            // Fetch the current record details to pre-fill the form
            $query = "SELECT * FROM $entity WHERE id='$id'";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
            ?>
                <form method="post">
                    <?php
                    switch ($entity) {
                        case 'products':
                            // Form for products
                            ?>
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="code">Code</label>
                                <input type="text" name="code" value="<?php echo $row['code']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="buying_price">Buying Price</label>
                                <input type="text" name="buying_price" value="<?php echo $row['buying_price']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="selling_price">Selling Price</label>
                                <input type="text" name="selling_price" value="<?php echo $row['selling_price']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity_alert">Quantity Alert</label>
                                <input type="text" name="quantity_alert" value="<?php echo $row['quantity_alert']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="tax">Tax</label>
                                <input type="text" name="tax" value="<?php echo $row['tax']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="category_id">Category ID</label>
                                <input type="text" name="category_id" value="<?php echo $row['category_id']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="unit_status">Unit Status</label>
                                <input type="text" name="unit_status" value="<?php echo $row['unit_status']; ?>" required>
                            </div>
                            <?php
                            break;

                        case 'orders':
                            // Form for orders
                            ?>
                            <div class="form-group">
                                <label for="customer_id">Customer ID</label>
                                <input type="text" name="customer_id" value="<?php echo $row['customer_id']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="order_date">Order Date</label>
                                <input type="date" name="order_date" value="<?php echo $row['order_date']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="order_status">Order Status</label>
                                <input type="text" name="order_status" value="<?php echo $row['order_status']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="total_products">Total Products</label>
                                <input type="number" name="total_products" value="<?php echo $row['total_products']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="sub_total">Sub Total</label>
                                <input type="text" name="sub_total" value="<?php echo $row['sub_total']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="vat">VAT</label>
                                <input type="text" name="vat" value="<?php echo $row['vat']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="total">Total</label>
                                <input type="text" name="total" value="<?php echo $row['total']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="invoice_no">Invoice No.</label>
                                <input type="text" name="invoice_no" value="<?php echo $row['invoice_no']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="payment_type">Payment Type</label>
                                <input type="text" name="payment_type" value="<?php echo $row['payment_type']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="cash">Cash</label>
                                <input type="text" name="cash" value="<?php echo $row['cash']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="exchange">Exchange</label>
                                <input type="text" name="exchange" value="<?php echo $row['exchange']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <input type="text" name="status" value="<?php echo $row['status']; ?>" required>
                            </div>
                            <?php
                            break;

                        case 'order_details':
                            // Form for order_details
                            ?>
                            <div class="form-group">
                                <label for="order_id">Order ID</label>
                                <input type="text" name="order_id" value="<?php echo $row['order_id']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="products_id">Products ID</label>
                                <input type="text" name="products_id" value="<?php echo $row['products_id']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="unitcost">Unit Cost</label>
                                <input type="text" name="unitcost" value="<?php echo $row['unitcost']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="total">Total</label>
                                <input type="text" name="total" value="<?php echo $row['total']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <input type="text" name="status" value="<?php echo $row['status']; ?>" required>
                            </div>
                            <?php
                            break;

                        case 'customer':
                            
                            ?>
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" value="<?php echo $row['address']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <input type="text" name="status" value="<?php echo $row['status']; ?>" required>
                            </div>
                            <?php
                            break;

                        case 'categories':
                            // Form for categories
                            ?>
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" name="description" value="<?php echo $row['description']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <input type="text" name="status" value="<?php echo $row['status']; ?>" required>
                            </div>
                            <?php
                            break;
                    }
                    ?>

                    <button type="submit" class="btn">Update</button>
                </form>
            <?php
            } else {
                echo "<p>Record not found.</p>";
            }
        }
    } else {
        echo "<p>Invalid request.</p>";
    }

    mysqli_close($conn);
    ?>

    <a href="index.php" class="btn">Back to Home</a>
</div>

</body>
</html>