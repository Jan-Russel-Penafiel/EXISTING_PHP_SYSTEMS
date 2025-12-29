<?php
// update_products.php

// Include database connection
include("database_connection.php");

$success = false;

// Check if the request method is POST and required data is set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['field']) && isset($_POST['value'])) {
    $id = $_POST['id'];
    $field = $_POST['field'];
    $value = $_POST['value'];

    // Update the record in the database
    $query = "UPDATE products SET $field = '$value' WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $success = true;
    }
}

// Redirect back to index_order_details.php with success message
header("Location: index_order_details.php?success=" . ($success ? 'true' : 'false'));
exit(); // Ensure script execution stops after redirection
?>