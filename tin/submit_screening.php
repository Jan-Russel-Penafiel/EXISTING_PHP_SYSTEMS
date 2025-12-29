<?php
// Database connection parameters
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "0922";   // Change this to your database password

// Create a new connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $screening = $_POST['screening'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];

    // Prepare an SQL query to insert the new screening record
    $query = "INSERT INTO screening (screening, date, time, venue) 
              VALUES (?, ?, ?, ?)";

    // Initialize prepared statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters
        $stmt->bind_param('ssss', $screening, $date, $time, $venue);

        // Execute the query
        if ($stmt->execute()) {
            // Redirect to the display_screening.php page after successful insertion
            header("Location: display_screening.php");
            exit(); // Always call exit after header redirection
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    // Close the connection
    $conn->close();
}
?>
