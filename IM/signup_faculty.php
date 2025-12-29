<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "0922", "ehrdb");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Extract and sanitize the values from the form
    $IDNumber = mysqli_real_escape_string($conn, $data['IDNumber']);
    $GmailAccount = mysqli_real_escape_string($conn, $data['GmailAccount']);
    $password = mysqli_real_escape_string($conn, $data['password']);

    // Check if the Gmail account already exists in the database
    $checkQuery = "SELECT COUNT(*) AS count FROM accounts WHERE GmailAccount = '$GmailAccount'";
    $result = mysqli_query($conn, $checkQuery);
    $row = mysqli_fetch_assoc($result);

    if ($row['count'] > 0) {
        // Duplicate Gmail found, send error response
        echo json_encode(['success' => false, 'message' => 'This Gmail account is already registered.']);
    } else {
        // No duplicate found, proceed with the insertion
        $query = "INSERT INTO accounts (IDNumber, GmailAccount, password) VALUES ('$IDNumber', '$GmailAccount', '$password')";

        if (mysqli_query($conn, $query)) {
            // Send success response back to the JavaScript
            echo json_encode(['success' => true]);
        } else {
            // Send error response for insertion failure
            echo json_encode(['success' => false, 'message' => 'Error inserting data: ' . mysqli_error($conn)]);
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
