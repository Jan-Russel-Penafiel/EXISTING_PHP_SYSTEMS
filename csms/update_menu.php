<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form has been submitted with price and quantity data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    // Loop through the items and update each one
    foreach ($_POST['quantity'] as $item_id => $new_quantity) {
        // Get the price for the item
        $new_price = $_POST['price'][$item_id];

        // Make sure the price and quantity are valid
        if ($new_quantity < 0) {
            $errors[] = "Quantity for item ID $item_id cannot be negative.";
        }
        if ($new_price < 0) {
            $errors[] = "Price for item ID $item_id cannot be negative.";
        }

        if (empty($errors)) {
            // Prepare the SQL statement to update the price and quantity
            $stmt = $conn->prepare("UPDATE menu SET price = ?, quantity = ? WHERE id = ?");
            $stmt->bind_param("dii", $new_price, $new_quantity, $item_id);

            if (!$stmt->execute()) {
                $errors[] = "Failed to update menu item with ID $item_id.";
            }
            $stmt->close();
        }
    }

    // If there are no errors, display success message
    if (empty($errors)) {
        $_SESSION['success'] = "Menu updated successfully!";
    } else {
        $_SESSION['errors'] = $errors;
    }
}

$conn->close();

header("Location: menu1.php"); // Redirect to the menu management page
exit;
?>
