<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['GmailAccount'])) {
    die("You must be logged in to delete appointments.");
}

// Connect to the database
$conn = mysqli_connect('localhost', 'root', '0922', 'ehrdb');

// Function to check connection and re-establish if needed
function checkConnection($conn) {
    if ($conn === null || !mysqli_ping($conn)) {
        $conn = mysqli_connect('localhost', 'root', '0922', 'ehrdb');
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }
    return $conn;
}

// Initialize connection variable
$conn = checkConnection($conn);

// Handle deletion logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Start transaction to ensure all-or-nothing deletion
    mysqli_begin_transaction($conn);

    try {
        // Delete selected student appointments
        if (!empty($_POST['appointment_ids'])) {
            $appointment_ids = $_POST['appointment_ids'];
            $deleteQuery = "DELETE FROM appointments WHERE Num = ?";
            $stmt = $conn->prepare($deleteQuery);

            foreach ($appointment_ids as $id) {
                $stmt->bind_param("i", $id); // Use integer type for 'Num'
                if (!$stmt->execute()) {
                    // Log any errors
                    error_log("Error deleting appointment ID $id: " . $stmt->error);
                    throw new Exception("Error deleting student appointment ID: $id");
                }
            }
            $stmt->close();
        }

        // Delete selected faculty appointments
        if (!empty($_POST['faculty_appointment_ids'])) {
            $faculty_appointment_ids = $_POST['faculty_appointment_ids'];
            $deleteQuery = "DELETE FROM faculty_appointments WHERE Num = ?";
            $stmt = $conn->prepare($deleteQuery);

            foreach ($faculty_appointment_ids as $id) {
                $stmt->bind_param("i", $id); // Use integer type for 'Num'
                if (!$stmt->execute()) {
                    // Log any errors
                    error_log("Error deleting faculty appointment ID $id: " . $stmt->error);
                    throw new Exception("Error deleting faculty appointment ID: $id");
                }
            }
            $stmt->close();
        }

        // Commit the transaction after successful deletion
        mysqli_commit($conn);

        // Set success message and redirect
        $_SESSION['successMessage'] = "Selected appointments deleted successfully.";
        header('Location: display_online_appointment.php');
        exit();

    } catch (Exception $e) {
        // Rollback transaction if an error occurred
        mysqli_rollback($conn);
        error_log("Transaction failed: " . $e->getMessage());
        $_SESSION['errorMessage'] = "Failed to delete appointments. Please try again.";
        header('Location: display_online_appointment.php');
        exit();
    }
}

// Close the database connection
mysqli_close($conn);
?>
