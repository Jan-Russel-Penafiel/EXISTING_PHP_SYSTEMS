<?php
include("database_connection.php");

if(isset($_GET['entity']) && isset($_GET['id'])) {
    $entity = $_GET['entity'];
    $id = $_GET['id'];

    // Define the delete query based on the entity
    switch($entity) {
        case 'products':
            $query = "DELETE FROM products WHERE id = ?";
            break;
        case 'orders':
            $query = "DELETE FROM Orders WHERE id = ?";
            break;
        case 'order_details':
            $query = "DELETE FROM order_details WHERE id = ?";
            break;
        case 'customer':
            $query = "DELETE FROM Customer WHERE id = ?";
            break;
        case 'categories':
            $query = "DELETE FROM Categories WHERE id = ?";
            break;
        default:
            echo "Invalid entity";
            exit;
    }

    // Prepare the query
    $stmt = mysqli_prepare($conn, $query);

    // Bind parameters
    mysqli_stmt_bind_param($stmt, 'i', $id);

    // Execute the statement
    $result = mysqli_stmt_execute($stmt);

    if($result) {
        echo '<script type="text/javascript">alert("Record deleted successfully!");document.location.href="index.php";</script>';
    } else {
        echo '<script type="text/javascript">alert("Failed to delete record!");document.location.href="index.php";</script>';
    }
} else {
    echo '<script type="text/javascript">alert("Missing entity or ID parameter!");document.location.href="index.php";</script>';
    exit;
}
?>