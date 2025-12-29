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
                    url: "update_data.php",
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
                    <th>Order ID</th>
                    <th>Products ID</th>
                    <th>Quantity</th>
                    <th>Unitcost</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("database_connection.php");

                // Retrieve product details from the database
                $query = "SELECT * FROM order_details";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"order_id\", \"" . $row['order_id'] . "\")'>" . $row['order_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"products_id\", \"" . $row['products_id'] . "\")'>" . $row['products_id'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"quantity\", \"" . $row['quantity'] . "\")'>" . $row['quantity'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"unitcost\", \"" . $row['unitcost'] . "\")'>" . $row['unitcost'] . "</td>";
                        echo "<td class='editable' onclick='editField(" . $row['id'] . ", \"total\", \"" . $row['total'] . "\")'>" . $row['total'] . "</td>";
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
