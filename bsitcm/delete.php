<?php
include("database_connection.php");

if (isset($_GET['entity']) && isset($_GET['id'])) {
    $entity = $_GET['entity'];
    $id = $_GET['id'];

    if ($entity == 'bsit') {
        $query = "DELETE FROM bsit WHERE Num = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo "Record deleted successfully";
        } else {
            echo "Error deleting record: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid entity specified.";
    }
} else {
    echo "Invalid parameters.";
}

$conn->close();
?>
