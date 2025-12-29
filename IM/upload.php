<?php
session_start();
include("database_connection.php");

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if a file was uploaded
    if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] == UPLOAD_ERR_OK) {
        $idNumber = $_SESSION['IDNumber'];
        $gmailAccount = $_SESSION['GmailAccount'];

        // Remove the maxFileSize limit (or comment it out)
        // $maxFileSize = 2 * 1024 * 1024; // 2 MB
        // $fileSize = $_FILES['profilePicture']['size'];

        // No need to check file size if the limit has been removed
        // if ($fileSize > $maxFileSize) {
        //     echo "File size exceeds the maximum limit of 2 MB.";
        //     exit();
        // }

        // Specify the directory to save the uploaded files
        $uploadDir = 'downloads/';
        $fileName = basename($_FILES['profilePicture']['name']);
        $targetFilePath = $uploadDir . $fileName;

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['profilePicture']['tmp_name'], $targetFilePath)) {
            // Prepare an SQL statement to update the profile picture path in the database
            $sql = "UPDATE personal_info SET ProfilePicture = ? WHERE IDNumber = ? AND GmailAccount = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $fileName, $idNumber, $gmailAccount);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo "Profile picture uploaded successfully!";
            } else {
                echo "Failed to update profile picture in the database.";
            }
        } else {
            echo "Error moving uploaded file.";
        }
    } else {
        echo "No file uploaded or there was an upload error.";
    }
}
?>
