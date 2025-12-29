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
        <h1>Insert Products Page</h1>
    </div>
    <div align="center">
        <form action="save_products.php" method="POST">
            <div><label>ID:</label><input type="text" name="id" /></div>
            <div><label>Name:</label><input type="text" name="name" /></div>
            <div><label>Code:</label><input type="text" name="code" /></div>
            <div><label>Quantity:</label><input type="text" name="quantity" /></div>
            <div><label>Buying Price:</label><input type="text" name="buying_price" /></div>
            <div><label>Selling Price:</label><input type="text" name="selling_price" /></div>
            <div><label>Quantity Alert:</label><input type="text" name="quantity_alert" /></div>
            <div><label>Tax:</label><input type="text" name="tax" /></div>
            <div><label>Category ID:</label><input type="text" name="category_id" /></div>
            <div><label>Unit Status:</label><input type="text" name="unit_status" /></div>
            <div><input type="submit" value="Insert" /></div>
        </form>
    </div>
</body>
</html>
