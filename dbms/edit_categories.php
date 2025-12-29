<!DOCTYPE html>
<html>
<head>
    <title>Data Listing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .editable {
            cursor: pointer;
            background-color: #fff;
            transition: background-color 0.3s;
        }
        .editable:hover {
            background-color: #f2f2f2;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        // Function to handle inline editing
        function editField(id, field, value, tableName) {
            var newValue = prompt("Enter new value for " + field + ":", value);
            if (newValue != null && newValue.trim() !== "") {
                $.ajax({
                    type: "POST",
                    url: "update.php",
                    data: { id: id, field: field, value: newValue, table: tableName },
                    success: function(response) {
                        if (response === "success") {
                            $("#" + id + "-" + field).text(newValue);
                        } else {
                            alert("Error updating " + field);
                        }
                    }
                });
            }
        }
    </script>
</head>
<body>
    <div align="center">
        <h1>Product Listing</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Quantity</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Quantity Alert</th>
                    <th>Tax</th>
                    <th>Category ID</th>
                    <th>Unit Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("database_connection.php");
                $query = "SELECT * FROM products";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"name\", \"" . $row['name'] . "\", \"products\")' id='" . $row['id'] . "-name'>" . $row['name'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"code\", \"" . $row['code'] . "\", \"products\")' id='" . $row['id'] . "-code'>" . $row['code'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity\", \"" . $row['quantity'] . "\", \"products\")' id='" . $row['id'] . "-quantity'>" . $row['quantity'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"buying_price\", \"" . $row['buying_price'] . "\", \"products\")' id='" . $row['id'] . "-buying_price'>" . $row['buying_price'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"selling_price\", \"" . $row['selling_price'] . "\", \"products\")' id='" . $row['id'] . "-selling_price'>" . $row['selling_price'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity_alert\", \"" . $row['quantity_alert'] . "\", \"products\")' id='" . $row['id'] . "-quantity_alert'>" . $row['quantity_alert'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"tax\", \"" . $row['tax'] . "\", \"products\")' id='" . $row['id'] . "-tax'>" . $row['tax'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"category_id\", \"" . $row['category_id'] . "\", \"products\")' id='" . $row['id'] . "-category_id'>" . $row['category_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"unit_status\", \"" . $row['unit_status'] . "\", \"products\")' id='" . $row['id'] . "-unit_status'>" . $row['unit_status'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>No products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div align="center">
        <h1>Order Listing</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer ID</th>
                    <th>Order Date</th>
                    <th>Order Status</th>
                    <th>Total Products</th>
                    <th>Sub Total</th>
                    <th>Vat</th>
                    <th>Total</th>
                    <th>Invoice No.</th>
                    <th>Payment Type</th>
                    <th>Cash</th>
                    <th>Exchange</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM orders";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"customer_id\", \"" . $row['customer_id'] . "\", \"orders\")'>" . $row['customer_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_date\", \"" . $row['order_date'] . "\", \"orders\")'>" . $row['order_date'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_status\", \"" . $row['order_status'] . "\", \"orders\")'>" . $row['order_status'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total_products\", \"" . $row['total_products'] . "\", \"orders\")'>" . $row['total_products'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"sub_total\", \"" . $row['sub_total'] . "\", \"orders\")'>" . $row['sub_total'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"vat\", \"" . $row['vat'] . "\", \"orders\")'>" . $row['vat'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total\", \"" . $row['total'] . "\", \"orders\")'>" . $row['total'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"invoice_no\", \"" . $row['invoice_no'] . "\", \"orders\")'>" . $row['invoice_no'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"payment_type\", \"" . $row['payment_type'] . "\", \"orders\")'>" . $row['payment_type'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"cash\", \"" . $row['cash'] . "\", \"orders\")'>" . $row['cash'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"exchange\", \"" . $row['exchange'] . "\", \"orders\")'>" . $row['exchange'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"status\", \"" . $row['status'] . "\", \"orders\")'>" . $row['status'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='13'>No orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div align="center">
        <h1>Order Details Listing</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order ID</th>
                    <th>Product ID</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM order_details";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_id\", \"" . $row['order_id'] . "\", \"order_details\")'>" . $row['order_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"product_id\", \"" . $row['product_id'] . "\", \"order_details\")'>" . $row['product_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity\", \"" . $row['quantity'] . "\", \"order_details\")'>" . $row['quantity'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"unit_price\", \"" . $row['unit_price'] . "\", \"order_details\")'>" . $row['unit_price'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total\", \"" . $row['total'] . "\", \"order_details\")'>" . $row['total'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No order details found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div align="center">
        <h1>Customer Listing</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM customers";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"name\", \"" . $row['name'] . "\", \"customers\")'>" . $row['name'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"phone\", \"" . $row['phone'] . "\", \"customers\")'>" . $row['phone'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"address\", \"" . $row['address'] . "\", \"customers\")'>" . $row['address'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No customers found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div align="center">
        <h1>Category Listing</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM categories";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"name\", \"" . $row['name'] . "\", \"categories\")'>" . $row['name'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"description\", \"" . $row['description'] . "\", \"categories\")'>" . $row['description'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No categories found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
