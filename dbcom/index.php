<!DOCTYPE html>
<html>
<head>
    <title>peñafiel_sales_ordering DBMS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
            text-transform: uppercase;
        }
        .center {
            text-align: center;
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
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .form-container {
            margin: 20px 0;
            padding: 20px;
            background-color: #fff;
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .search-input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 2px solid #ccc;
            border-radius: 4px;
        }
    </style>
    
    <script>
        // Function to filter table rows based on search input
        function searchTable(tableId, searchInput) {
            var filter = searchInput.value.toLowerCase();
            var rows = document.querySelectorAll("#" + tableId + " tbody tr");
            
            rows.forEach(row => {
                var cells = row.getElementsByTagName("td");
                var match = false;
                
                for (var i = 0; i < cells.length; i++) {
                    if (cells[i].innerText.toLowerCase().indexOf(filter) > -1) {
                        match = true;
                        break;
                    }
                }
                
                row.style.display = match ? "" : "none";
            });
        }
    </script>
</head>
<body>

<h1>Welcome to DBMS</h1>
<div class="center">
    <a href="insert.php" class="btn">INSERT</a>
</div>

<h2>Products</h2>
<input type="text" class="search-input" placeholder="Search in Products..." onkeyup="searchTable('productsTable', this)">
<table id="productsTable">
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
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM products";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['code']."</td>";
                echo "<td>".$row['quantity']."</td>";
                echo "<td>".$row['buying_price']."</td>";
                echo "<td>".$row['selling_price']."</td>";
                echo "<td>".$row['quantity_alert']."</td>";
                echo "<td>".$row['tax']."</td>";
                echo "<td>".$row['category_id']."</td>";
                echo "<td>".$row['unit_status']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?entity=products&id=".$row['id']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"products\", ".$row['id'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

<h2>Orders</h2>
<input type="text" class="search-input" placeholder="Search in Orders..." onkeyup="searchTable('ordersTable', this)">
<table id="ordersTable">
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
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM orders";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['customer_id']."</td>";
                echo "<td>".$row['order_date']."</td>";
                echo "<td>".$row['order_status']."</td>";
                echo "<td>".$row['total_products']."</td>";
                echo "<td>".$row['sub_total']."</td>";
                echo "<td>".$row['vat']."</td>";
                echo "<td>".$row['total']."</td>";
                echo "<td>".$row['invoice_no']."</td>";
                echo "<td>".$row['payment_type']."</td>";
                echo "<td>".$row['cash']."</td>";
                echo "<td>".$row['exchange']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?entity=orders&id=".$row['id']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"orders\", ".$row['id'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='14'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

<h2>Order Details</h2>
<input type="text" class="search-input" placeholder="Search in Order Details..." onkeyup="searchTable('orderDetailsTable', this)">
<table id="orderDetailsTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Order ID</th>
            <th>Products ID</th>
            <th>Quantity</th>
            <th>Unit Cost</th>
            <th>Total</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM order_details";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['order_id']."</td>";
                echo "<td>".$row['products_id']."</td>";
                echo "<td>".$row['quantity']."</td>";
                echo "<td>".$row['unitcost']."</td>";
                echo "<td>".$row['total']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?entity=order_details&id=".$row['id']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"order_details\", ".$row['id'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

<h2>Customer</h2>
<input type="text" class="search-input" placeholder="Search in Customer..." onkeyup="searchTable('customerTable', this)">
<table id="customerTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM customer";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['phone']."</td>";
                echo "<td>".$row['address']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?entity=customer&id=".$row['id']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"customer\", ".$row['id'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

<h2>Categories</h2>
<input type="text" class="search-input" placeholder="Search in Categories..." onkeyup="searchTable('categoriesTable', this)">
<table id="categoriesTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM categories";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['description']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?entity=categories&id=".$row['id']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"categories\", ".$row['id'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

</body>
</html>
