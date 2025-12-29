<?php
session_start();
include 'db_connection.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Check if the service exists
    $check_sql = "SELECT * FROM services WHERE id = $id";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Delete the service
        $delete_sql = "DELETE FROM services WHERE id = $id";
        if (mysqli_query($conn, $delete_sql)) {
            // Redirect to the manage services page with success message
            header("Location: manage_services.php?success=Service deleted successfully!");
            exit();
        } else {
            // Redirect with error message if deletion fails
            header("Location: manage_services.php?error=Error deleting service: " . mysqli_error($conn));
            exit();
        }
    } else {
        // Redirect with error message if service is not found
        header("Location: manage_services.php?error=Service not found.");
        exit();
    }
} else {
    // Redirect with error message if no ID is provided
    header("Location: manage_services.php?error=No service ID provided.");
    exit();
}
?>
