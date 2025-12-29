<?php
// Include the database connection file
// Database connection
$servername = "localhost";  // replace with your server name
$username = "root";         // replace with your database username
$password = "0922";             // replace with your database password
$dbname = "sgrs";      // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Check if the form data is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the student data from the form
    $id = $_POST['id'];
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $email = $_POST['Email'];

    // Validate the form data (optional, but recommended)
    if (empty($firstName) || empty($lastName) || empty($email)) {
        echo "All fields are required!";
        exit;
    }

    // Prepare the SQL query to update the student information
    $query = "UPDATE students SET FirstName = ?, LastName = ?, Email = ? WHERE id = ?";

    // Prepare and execute the query
    if ($stmt = $conn->prepare($query)) {
        // Bind the parameters
        $stmt->bind_param("sssi", $firstName, $lastName, $email, $id);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to the students' list page after successful update
            header("Location: display_student.php");
            exit;
        } else {
            // Display an error message if update fails
            echo "Error updating record: " . $conn->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        // Error in preparing the query
        echo "Error preparing the query: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
