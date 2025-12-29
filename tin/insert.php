<?php
include("database_connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entity = $_POST['entity'];

    if ($entity == 'products') {
        $name = $_POST['name'];
        $code = $_POST['code'];
        $quantity = $_POST['quantity'];
        $buying_price = $_POST['buying_price'];
        $selling_price = $_POST['selling_price'];
        $quantity_alert = $_POST['quantity_alert'];
        $tax = $_POST['tax'];
        $category_id = $_POST['category_id'];
        $unit_status = $_POST['unit_status'];

        $query = "INSERT INTO products (name, code, quantity, buying_price, selling_price, quantity_alert, tax, category_id, unit_status) 
                  VALUES ('$name', '$code', '$quantity', '$buying_price', '$selling_price', '$quantity_alert', '$tax', '$category_id', '$unit_status')";
    } elseif ($entity == 'orders') {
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

        $query = "INSERT INTO orders (customer_id, order_date, order_status, total_products, sub_total, vat, total, invoice_no, payment_type, cash, exchange, status) 
                  VALUES ('$customer_id', '$order_date', '$order_status', '$total_products', '$sub_total', '$vat', '$total', '$invoice_no', '$payment_type', '$cash', '$exchange', '$status')";
    } elseif ($entity == 'order_details') {
        $order_id = $_POST['order_id'];
        $products_id = $_POST['products_id'];
        $quantity = $_POST['quantity'];
        $unit_cost = $_POST['unit_cost'];
        $total = $_POST['total'];
        $status = $_POST['status'];

        $query = "INSERT INTO order_details (order_id, products_id, quantity, unit_cost, total, status) 
                  VALUES ('$order_id', '$products_id', '$quantity', '$unit_cost', '$total', '$status')";
    } elseif ($entity == 'customers') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $status = $_POST['status'];

        $query = "INSERT INTO customer (name, email, phone, address, status) 
                  VALUES ('$name', '$email', '$phone', '$address', '$status')";
    } elseif ($entity == 'categories') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $status = $_POST['status'];

        $query = "INSERT INTO categories (name, description, status) 
                  VALUES ('$name', '$description', '$status')";
    }

    if (mysqli_query($conn, $query)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Record</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 50px auto;
            padding: 20px;
            width: 35%;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input {
            margin-bottom: 15px;
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        select {
            margin-bottom: 15px;
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Insert Record</h1>
    <form method="post" action="insert.php">
        <label for="entity">Select Entity:</label>
        <select id="entity" name="entity" onchange="showForm(this.value)">
            <option value="products">Products</option>
            <option value="orders">Orders</option>
            <option value="order_details">Order Details</option>
            <option value="customers">Customers</option>
            <option value="categories">Categories</option>
        </select>
        <div id="formContainer">
            <!-- Forms will be dynamically loaded here -->
        </div>
        <button type="submit">Submit</button>
    </form>
</div>

<script>
function showForm(entity) {
    const formContainer = document.getElementById('formContainer');
    let formHTML = '';

    if (entity === 'products') {
        formHTML = `
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="code">Code:</label>
            <input type="text" id="code" name="code" required>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>
            <label for="buying_price">Buying Price:</label>
            <input type="number" id="buying_price" name="buying_price" required>
            <label for="selling_price">Selling Price:</label>
            <input type="number" id="selling_price" name="selling_price" required>
            <label for="quantity_alert">Quantity Alert:</label>
            <input type="number" id="quantity_alert" name="quantity_alert" required>
            <label for="tax">Tax:</label>
            <input type="number" id="tax" name="tax" required>
            <label for="category_id">Category ID:</label>
            <input type="number" id="category_id" name="category_id" required>
            <label for="unit_status">Unit Status:</label>
            <input type="text" id="unit_status" name="unit_status" required>
        `;
    } else if (entity === 'orders') {
        formHTML = `
            <label for="customer_id">Customer ID:</label>
            <input type="number" id="customer_id" name="customer_id" required>
            <label for="order_date">Order Date:</label>
            <input type="date" id="order_date" name="order_date" required>
            <label for="order_status">Order Status:</label>
            <input type="text" id="order_status" name="order_status" required>
            <label for="total_products">Total Products:</label>
            <input type="number" id="total_products" name="total_products" required>
            <label for="sub_total">Sub Total:</label>
            <input type="number" id="sub_total" name="sub_total" required>
            <label for="vat">Vat:</label>
            <input type="number" id="vat" name="vat" required>
            <label for="total">Total:</label>
            <input type="number" id="total" name="total" required>
            <label for="invoice_no">Invoice No.:</label>
            <input type="text" id="invoice_no" name="invoice_no" required>
            <label for="payment_type">Payment Type:</label>
            <input type="text" id="payment_type" name="payment_type" required>
            <label for="cash">Cash:</label>
            <input type="number" id="cash" name="cash" required>
            <label for="exchange">Exchange:</label>
            <input type="number" id="exchange" name="exchange" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'order_details') {
        formHTML = `
            <label for="order_id">Order ID:</label>
            <input type="number" id="order_id" name="order_id" required>
            <label for="products_id">Products ID:</label>
            <input type="number" id="products_id" name="products_id" required>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>
            <label for="unit_cost">Unit Cost:</label>
            <input type="number" id="unit_cost" name="unit_cost" required>
            <label for="total">Total:</label>
            <input type="number" id="total" name="total" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'customer') {
        formHTML = `
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" required>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'categories') {
        formHTML = `
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="description">Description:</label>
            <input type="text" id="description" name="description" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    }

    formContainer.innerHTML = formHTML;
}
</script>
</body>
</html>
