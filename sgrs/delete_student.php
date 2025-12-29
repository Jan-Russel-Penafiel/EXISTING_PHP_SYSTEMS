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

// Check if the student ID is set in the URL
if (isset($_GET['id'])) {
    $studentId = $_GET['id'];

    // Begin a transaction to ensure both delete operations succeed together
    $conn->begin_transaction();

    try {
        // First, delete the lesson plan associated with the student
        $deleteLessonPlanSql = "DELETE FROM lesson_plan WHERE id = ?";
        $deleteLessonPlanStmt = $conn->prepare($deleteLessonPlanSql);
        $deleteLessonPlanStmt->bind_param("i", $studentId);
        $deleteLessonPlanStmt->execute();
        $deleteLessonPlanStmt->close();

        // Then, delete the student record from the students table
        $deleteStudentSql = "DELETE FROM students WHERE id = ?";
        $deleteStudentStmt = $conn->prepare($deleteStudentSql);
        $deleteStudentStmt->bind_param("i", $studentId);
        
        if ($deleteStudentStmt->execute()) {
            // Commit the transaction if both deletes were successful
            $conn->commit();
            header("Location: display_student.php?msg=Student and associated lesson plan deleted successfully");
            exit();
        } else {
            throw new Exception("Error deleting student: " . $conn->error);
        }
    } catch (Exception $e) {
        // If any error occurs, roll back the transaction
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid student ID.";
}

// Close the connection
$conn->close();
?>
