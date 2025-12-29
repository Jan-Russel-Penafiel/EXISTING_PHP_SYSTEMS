<?php
session_start();
$studentId = $_SESSION['idnumber'] ?? ''; // Ensure you have a valid student ID

// Check if a file has been uploaded
if (isset($_POST['upload']) && isset($_FILES['profile_picture'])) {
    $targetDir = "uploads/"; // Folder where images will be saved
    $targetFile = $targetDir . basename($_FILES["profile_picture"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if the uploaded file is a valid image
    $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    if ($check === false) {
        die("File is not an image.");
    }

    // Validate file type (e.g., only allow JPG, JPEG, PNG, GIF)
    $allowedTypes = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowedTypes)) {
        die("Only JPG, JPEG, PNG, and GIF files are allowed.");
    }

    // Move the uploaded file to the target directory
    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile)) {
        // Save the file path to the database
        $host = "localhost";
        $dbname = "e_event";
        $username = "root";
        $password = "0922";
        $conn = new mysqli($host, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("UPDATE student_acc SET profile_picture = ? WHERE idnumber = ?");
        $stmt->bind_param("ss", $targetFile, $studentId);

        if ($stmt->execute()) {
            echo "Profile picture uploaded successfully!";
        } else {
            echo "Error updating profile picture.";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
