<!DOCTYPE html>
<html>
<head>
    <title>peñafiel_sales_ordering DBMS</title>
    <style>
        /* Add your CSS styles here */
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
    <a href="insert_orders.php" class="btn">Insert Data</a>
    <a href="delete_orders.php" class="btn">Delete Data</a>
    <a href="edit_orders.php" class="btn">Edit Data</a>
</div>

<table>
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
        include "database_connection.php";
        $query = "SELECT * FROM Orders";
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

<script>
    function insertData(id) {
        window.location.href = 'insert_orders.php?id=' + id;
    }

    function deleteData(id) {
        window.location.href = 'delete_orders.php?id=' + id;
    }

    function editData(id) {
        window.location.href = 'edit_orders.php?id=' + id;
    }

    function updateData(id) {
        window.location.href = 'update_orders.php?id=' + id;
    }
</script>