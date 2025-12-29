<?php 
include 'connect.php'; // Include your database connection

// Prepare and execute the SQL statement
$sql = "SELECT * FROM stud_info"; // Adjust the query as needed
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        // Create an array or output directly
        $students[] = $row;
    }
} else {
    $students = []; // No results found
}

// Close the connection
$conn->close();

// Return data as JSON (if you're using AJAX later)
header('Content-Type: application/json');
echo json_encode($students);
?>
