<?php
include('database_connection.php'); // Ensure correct DB connection file path

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $idNumber = $_POST['IDNumber'];
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $gmailAccount = $_POST['GmailAccount'];
    $department = $_POST['Department'];
    $position = $_POST['Position'];

    // Handle file upload
    $targetDir = "downloads/"; // Ensure this directory exists and is writable
    $targetFile = $targetDir . basename($_FILES["ProfilePicture"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is valid
    $check = getimagesize($_FILES["ProfilePicture"]["tmp_name"]);
    if ($check === false) {
        die("File is not an image.");
    }

    // Check file size (limit to 2MB)
    if ($_FILES["ProfilePicture"]["size"] > 2000000) {
        die("Sorry, your file is too large.");
    }

    // Allow only certain file formats
    if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
        die("Only JPG, JPEG, PNG & GIF files are allowed.");
    }

    // Upload file
    if (!move_uploaded_file($_FILES["ProfilePicture"]["tmp_name"], $targetFile)) {
        die("Error uploading your file.");
    }

    $profilePicture = $targetFile; // Path for database

    // Prepare SQL query
    $sql = "INSERT INTO faculty (ProfilePicture, IDNumber, FirstName, LastName, GmailAccount, Department, Position) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Prepare and execute the statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssss", $profilePicture, $idNumber, $firstName, $lastName, $gmailAccount, $department, $position);
        $stmt->execute();
        $stmt->close();

        // Redirect to login_faculty.html with a success parameter
        header("Location: login_faculty.html?success=true");
        exit();
    }
}
?>
