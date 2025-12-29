<!DOCTYPE html>
<html>
<head>
    <title>peñafiel_sales_ordering DBMS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1 {
            text-align: center;
        }
        .center {
            text-align: center;
        }
        .btn {
            background-color: #4CAF50;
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
        }
    </style>
</head>
<body>

<h1>Welcome to DBMS</h1>
<div class="center">
    <a href="insert_products.php" class="btn">Insert Data</a>
    <a href="delete_products.php" class="btn">Delete Data</a>
    <a href="edit_products.php" class="btn">Edit Data</a>
</div>
</div>

<table  id="productsTable">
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
        $query = "SELECT * FROM products ";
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
            }
        } else {
            echo "<tr><td colspan='10'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>

</body>
</html>

<div id="selectedRowDetails"></div>

<script>
    function insertData(id) {
        // Redirect or perform AJAX call to insert_products.php?id=id
        window.location.href = 'insert_products.php?id=' + id;
    }

    function deleteData(id) {
        // Redirect or perform AJAX call to delete_products.php?id=id
        window.location.href = 'delete_products.php?id=' + id;
    }

    function editData(id) {
        // Redirect or perform AJAX call to edit_products.php?id=id
        window.location.href = 'edit_products.php?id=' + id;
    }

    function updateData(id) {
        // Redirect or perform AJAX call to update_products.php?id=id
        window.location.href = 'update_products.php?id=' + id;
    }
</script>
