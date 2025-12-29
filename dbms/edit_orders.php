<!DOCTYPE html>
<html>
<>
    <title>Product Listing</title>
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
        function editField(id, field, value) {
            // Display input field for editing
            var newValue = prompt("Enter new value for " + field + ":", value);
            if (newValue != null && newValue.trim() !== "") {
                // Send AJAX request to update the field
                $.ajax({
                    type: "POST",
                    url: "update_orders.php",
                    data: { id: id, field: field, value: newValue },
                    success: function(response) {
                        if (response === "success") {
                            // Update the value in the table cell
                            $("#" + id + "-" + field).text(newValue);
                        } else {
                            alert("Successfully Update " + field);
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
    </div>
    <div align="center">
        <table border="1">
            <thead>
                <tr>
            <th>ID</th>
            <th>Customers ID</th>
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
                include("database_connection.php");

                // Retrieve product details from the database
                $query = "SELECT * FROM Orders";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"customer_id\", \"" . $row['customer_id'] . "\")'>" . $row['customer_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_date\", \"" . $row['order_date'] . "\")'>" . $row['order_date'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_status\", \"" . $row['order_status'] . "\")'>" . $row['order_status'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total_products\", \"" . $row['total_products'] . "\")'>" . $row['total_products'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"sub_total\", \"" . $row['sub_total'] . "\")'>" . $row['sub_total'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"vat\", \"" . $row['vat'] . "\")'>" . $row['vat'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total\", \"" . $row['total'] . "\")'>" . $row['total'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"invoice_no\", \"" . $row['invoice_no'] . "\")'>" . $row['invoice_no'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"payment_type\", \"" . $row['payment_type'] . "\")'>" . $row['payment_type'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"cash\", \"" . $row['cash'] . "\")'>" . $row['cash'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"exchange\", \"" . $row['exchange'] . "\")'>" . $row['exchange'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"status\", \"" . $row['status'] . "\")'>" . $row['status'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='11'>No products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
