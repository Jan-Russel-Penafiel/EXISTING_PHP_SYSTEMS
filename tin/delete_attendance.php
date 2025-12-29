<?php
// Database connection
$host = "localhost";  // Database host
$dbname = "e_event";  // Database name
$username = "root";   // Database username
$password = "0922";   // Database password

$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ID number and date are provided
if (isset($_GET['idnumber']) && isset($_GET['date'])) {
    $idnumber = $_GET['idnumber'];
    $date = $_GET['date'];

    // Delete the attendance record
    $stmt = $conn->prepare("DELETE FROM attendance WHERE idnumber = ? AND date = ?");
    $stmt->bind_param("ss", $idnumber, $date);

    if ($stmt->execute()) {
        echo "<p>Attendance record for ID Number: $idnumber on $date has been deleted.</p>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// Close the database connection
$conn->close();
?>
