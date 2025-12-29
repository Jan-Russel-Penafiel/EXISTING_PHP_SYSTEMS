<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $sql = "INSERT INTO products (name, category, price, quantity, description) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdis", $name, $category, $price, $quantity, $description);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(240, 248, 226, 0.9), rgba(240, 248, 226, 0.9)),
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&q=80&w=1080') center/cover;
            font-family: 'Arial', sans-serif;
            color: #2c3e50;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            max-width: 600px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 2px solid #4a8505;
            animation: fadeIn 0.5s ease-out;
        }

        h1 {
            color: #2d5a27;
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        h1 i {
            margin-right: 10px;
            color: #4a8505;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #4a8505;
        }

        input, textarea {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid #dde8d6;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4a8505;
            box-shadow: 0 0 5px rgba(74, 133, 5, 0.3);
            background-color: #e8f5e9;
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(145deg, #4a8505, #2d5a27);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(74, 133, 5, 0.4);
        }

        /* Custom styling for number inputs */
        input[type="number"] {
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Placeholder styling */
        ::placeholder {
            color: #95a5a6;
            opacity: 0.7;
        }

        /* Add subtle animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        select {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid #dde8d6;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background-color: #f9f9f9;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        select:focus {
            outline: none;
            border-color: #4a8505;
            box-shadow: 0 0 5px rgba(74, 133, 5, 0.3);
            background-color: #e8f5e9;
        }

        /* Add a custom dropdown arrow */
        .form-group {
            position: relative;
        }

        .form-group:has(select)::after {
            content: '\f107';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #4a8505;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-leaf"></i>Add Agricultural Product</h1>
        <form method="POST">
            <div class="form-group">
                <i class="fas fa-seedling"></i>
                <input type="text" name="name" placeholder="Product Name" required>
            </div>
            <div class="form-group">
                <i class="fas fa-tags"></i>
                <select name="category" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Fruits">Fruits</option>
                    <option value="Grains">Grains</option>
                    <option value="Seeds">Seeds</option>
                    <option value="Fertilizers">Fertilizers</option>
                    <option value="Tools">Tools</option>
                </select>
            </div>
            <div class="form-group">
                <i class="fas fa-dollar-sign"></i>
                <input type="number" step="0.01" name="price" placeholder="Price" required>
            </div>
            <div class="form-group">
                <i class="fas fa-box"></i>
                <input type="number" name="quantity" placeholder="Quantity" required>
            </div>
            <div class="form-group">
                <i class="fas fa-align-left"></i>
                <textarea name="description" placeholder="Description"></textarea>
            </div>
            <button type="submit">
                <i class="fas fa-plus-circle"></i> Add Product
            </button>
        </form>
    </div>
</body>
</html>
