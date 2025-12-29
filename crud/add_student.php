<?php 
include 'connect.php';

// Check if required fields are set
if (isset($_POST['name']) && isset($_POST['course']) && isset($_POST['year']) && isset($_POST['section']) && isset($_POST['department']) && isset($_POST['campus']) && isset($_POST['number'])) {
    
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO stud_info (name, course, year_level, section, department, campus, number) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // Bind parameters
    $stmt->bind_param("sssssss", $_POST['name'], $_POST['course'], $_POST['year'], $_POST['section'], $_POST['department'], $_POST['campus'], $_POST['number']);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Data Added Successfully"; // Send success message
    } else {
        echo "Error: " . $stmt->error; // Send error message
    }

    // Close the statement
    $stmt->close();
}  else {
    echo "Error: Missing required fields."; // Handle case where fields are missing
}

// Close the connection
$conn->close();
?>
