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
                    url: "update_products.php",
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
            

                // Retrieve product details from the database
                $query = "SELECT * FROM products";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"name\", \"" . $row['name'] . "\")' id='" . $row['id'] . "-name'>" . $row['name'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"code\", \"" . $row['code'] . "\")' id='" . $row['id'] . "-code'>" . $row['code'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity\", \"" . $row['quantity'] . "\")' id='" . $row['id'] . "-quantity'>" . $row['quantity'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"buying_price\", \"" . $row['buying_price'] . "\")' id='" . $row['id'] . "-buying_price'>" . $row['buying_price'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"selling_price\", \"" . $row['selling_price'] . "\")' id='" . $row['id'] . "-selling_price'>" . $row['selling_price'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity_alert\", \"" . $row['quantity_alert'] . "\")' id='" . $row['id'] . "-quantity_alert'>" . $row['quantity_alert'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"tax\", \"" . $row['tax'] . "\")' id='" . $row['id'] . "-tax'>" . $row['tax'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"category_id\", \"" . $row['category_id'] . "\")' id='" . $row['id'] . "-category_id'>" . $row['category_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"unit_status\", \"" . $row['unit_status'] . "\")' id='" . $row['id'] . "-unit_status'>" . $row['unit_status'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='11'> No Products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
