<?php
require_once('connect.php');

if (isset($_POST['stud_id'])) {
    $id = $_POST['stud_id']; // Correct the key to 'stud_id'

    // Prepare and execute the DELETE statement
    $stmt = $conn->prepare("DELETE FROM stud_info WHERE stud_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Student Deleted Successfully";
    } else {
        echo "Error deleting student";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "No student ID received";
}
?>