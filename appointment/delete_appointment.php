<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if the appointment ID is set
if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    // Prepare the delete query
    $sql = "DELETE FROM appointments WHERE id = ?";

    // Prepare statement
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind the appointment ID to the statement
        mysqli_stmt_bind_param($stmt, "i", $appointment_id);

        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            // Redirect back to the manage appointments page with a success message
            header("Location: manage_appointments.php?status=success");
            exit();
        } else {
            // Error message if the query failed
            echo "Error deleting appointment: " . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        // Error preparing the statement
        echo "Error preparing query: " . mysqli_error($conn);
    }
} else {
    // If no ID is passed, redirect to the manage appointments page
    header("Location: manage_appointments.php");
    exit();
}

// Close the database connection
mysqli_close($conn);
?>
