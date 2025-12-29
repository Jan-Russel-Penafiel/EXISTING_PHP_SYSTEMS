<?php
session_start();
include("database_connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicineName = mysqli_real_escape_string($conn, $_POST['medicine_name']);
    $supplierName = 'SKSU ACCESS';
    $quantityChange = intval($_POST['quantity_change']);
    
    // Set low stock threshold
    $lowStockThreshold = 10;

    // Fetch current quantity
    $query = "SELECT quantity FROM medicine_inventory WHERE medicine_name = '$medicineName'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $currentQuantity = $row['quantity'];

        // Add quantity to current stock
        $newQuantity = $currentQuantity + $quantityChange;

        // Update quantity in the database
        $updateQuery = "UPDATE medicine_inventory SET quantity = $newQuantity WHERE medicine_name = '$medicineName'";
        if (mysqli_query($conn, $updateQuery)) {
            // Check if stock is low (below or equal to the threshold)
            if ($newQuantity <= $lowStockThreshold) {
                // Trigger low stock alert
                echo "<script>alert('Warning: Low stock for $medicineName! Current stock: $newQuantity');</script>";
            }

            // Redirect to display_inventory.php after update
            header("Location: display_inventory.php");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }

    } else {
        // If medicine does not exist, insert it with the provided quantity
        $insertQuery = "INSERT INTO medicine_inventory (medicine_name, supplier_name, quantity) VALUES ('$medicineName', '$supplierName', $quantityChange)";
        if (mysqli_query($conn, $insertQuery)) {
            // Trigger low stock alert if the initial quantity is below the threshold
            if ($quantityChange <= $lowStockThreshold) {
                echo "<script>alert('Warning: Low stock for $medicineName! Current stock: $quantityChange');</script>";
            }

            // Redirect to display_inventory.php after insert
            header("Location: insert_inventory.php");
            exit();
        } else {
            echo "Error inserting record: " . mysqli_error($conn);
        }
    }

    // Close database connection
    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Inventory</title>
    <style>

#backButton {
            display: inline-block; /* Allows padding and margin */
            background-color: #007bff; /* Blue background */
            color: white; /* White text */
            padding: 10px 20px; /* Padding around the text */
            font-size: 16px; /* Font size */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s, transform 0.2s; /* Transition effects */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow effect */
            margin: 10px; /* Margin for spacing */
            width: 7.5%;
        }

        #backButton:hover {
            background-color: green; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        #backButton:active {
            transform: translateY(0); /* Reset lift effect on click */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
            font-size: 18px;
            background-color: lightblue;
            padding: 20px;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
    
        body {
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: 100% 100%;
            background-attachment: fixed;
        }

        .container {
            max-width: 500px;
            width: 100%;
            background-color: rgba(173, 216, 230, 0.50); 
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            font-family: 'Fira Code', monospace;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-family: 'Fira Code', monospace;
        }


        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"], input[type="number"] {
            width: 95%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            transition: border-color 0.3s;
            font-family: 'Fira Code', monospace;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #28a745;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #218838;
            transform: scale(1.02);
        }

        button:active {
            transform: scale(0.98);
        }

        @media (max-width: 500px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <a id="backButton" href="display_inventory.php">Back</a>
        <h1>ADD MEDICINE</h1>
        <form method="POST" action="">
            <label for="medicine_name">Medicine Name:</label>
            <input type="text" name="medicine_name" id="medicine_name" placeholder="Enter Medicine Name" required>

            <label for="quantity_change">Quantity:</label>
            <input type="number" name="quantity_change" id="quantity_change" required>

            <button type="submit">Add to Inventory</button>
        </form>
    </div>
</body>
</html>
