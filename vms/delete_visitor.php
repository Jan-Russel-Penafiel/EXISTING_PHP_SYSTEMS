<?php
require_once 'config/db_connect.php';
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if ID is provided and is numeric
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid visitor ID";
    header("Location: dashboard.php");
    exit();
}

$visitor_id = mysqli_real_escape_string($conn, $_GET['id']);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // First delete related records from visitor_locations
    $sql_delete_locations = "DELETE FROM visitor_locations WHERE visitor_id = '$visitor_id'";
    if (!mysqli_query($conn, $sql_delete_locations)) {
        throw new Exception("Error deleting visitor locations");
    }

    // Then delete the visitor
    $sql_delete_visitor = "DELETE FROM visitors WHERE id = '$visitor_id'";
    if (!mysqli_query($conn, $sql_delete_visitor)) {
        throw new Exception("Error deleting visitor");
    }

    // Renumber the IDs
    $sql_renumber = "
        SET @count = 0;
        UPDATE visitors SET id = @count:= @count + 1 ORDER BY visit_date;
        ALTER TABLE visitors AUTO_INCREMENT = 1;
    ";
    
    // Execute each statement separately since mysqli_query can only handle one statement at a time
    mysqli_query($conn, "SET @count = 0");
    mysqli_query($conn, "UPDATE visitors SET id = @count:= @count + 1 ORDER BY visit_date");
    mysqli_query($conn, "ALTER TABLE visitors AUTO_INCREMENT = 1");

    // Update the corresponding visitor_locations records
    $sql_update_locations = "
        UPDATE visitor_locations vl
        JOIN visitors v ON vl.visitor_id = v.id
        SET vl.visitor_id = v.id
    ";
    mysqli_query($conn, $sql_update_locations);

    // Commit transaction
    mysqli_commit($conn);
    
    $_SESSION['success'] = "Visitor deleted successfully and IDs renumbered";
} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

// Close connection
mysqli_close($conn);

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?> 