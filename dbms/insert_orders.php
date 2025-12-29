<!DOCTYPE html>
<html>
<head>
    <title>Insert Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            animation: fadeInDown 1s ease;
        }

        .center {
            text-align: center;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            margin: 0 10px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #45a049;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
            background-color: #fff;
            animation: slideInLeft 1s ease;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #4CAF50;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #ddd;
        }

        table td {
            border-top: 1px solid #ddd;
        }

        /* Animation Keyframes */
        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-20px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <div align="center">
        <h1>Insert Orders Page</h1>
    </div>
    <div align="center">
        <form action="save_orders.php" method="POST">
            <div><label>ID:</label><input type="text" name="id" /></div>
            <div><label>Customer ID:</label><input type="text" name="customer_id" /></div>
            <div><label>Order Date:</label><input type="text" name="order_date" /></div>
            <div><label>Order Status:</label><input type="text" name="order_status" /></div>
            <div><label>Total Products:</label><input type="text" name="total_products" /></div>
            <div><label>Sub Total:</label><input type="text" name="sub_total" /></div>
            <div><label>Vat:</label><input type="text" name="vat" /></div>
            <div><label>Total:</label><input type="text" name="total" /></div>
            <div><label>Invoice No.:</label><input type="text" name="invoice_no" /></div>
            <div><label>Payment Type Status:</label><input type="text" name="payment_type" /></div>
            <div><label>Cash:</label><input type="text" name="cash" /></div>
            <div><label>Exchange:</label><input type="text" name="exchange" /></div>
            <div><label>Status:</label><input type="text" name="status" /></div>
            <div><input type="submit" value="Insert" /></div>
        </form>
    </div>
</body>
</html>
