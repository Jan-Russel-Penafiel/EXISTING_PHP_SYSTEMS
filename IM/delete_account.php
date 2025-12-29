<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "0922", "ehrdb");

// Check if the connection was successful
if (!$conn) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]));
}

// Handle the POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the JSON data from the request
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['IDNumber'])) {
        $IDNumber = $data['IDNumber'];

        // Prepare the delete statement to remove a specific account
        $stmt = $conn->prepare("DELETE FROM accounts WHERE IDNumber = ?");

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
            exit();
        }

        // Bind the parameter
        $stmt->bind_param("i", $IDNumber);

        // Execute the statement
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => "Account with IDNumber $IDNumber deleted successfully."]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No account found with the given IDNumber.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting account: ' . $stmt->error]);
        }

        // Close the statement
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'IDNumber parameter is missing.']);
    }
}

// Close the database connection
mysqli_close($conn);
?>
