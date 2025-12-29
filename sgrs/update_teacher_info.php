<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

// Database connection credentials
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch and sanitize POST data
    $class = isset($_POST['class']) ? $_POST['class'] : ''; // Single class selection
    $semester = isset($_POST['semester']) ? $_POST['semester'] : '';
    $subjects = isset($_POST['subject']) ? $_POST['subject'] : []; // Multiple subjects selection

    // Convert multiple subjects into comma-separated string
    $subjects_str = implode(',', array_map('htmlspecialchars', $subjects));
    $semester = htmlspecialchars($semester);

    // Update teacher info in the database
    $sql = "UPDATE teacher SET Class = ?, Semester = ?, Subject = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssi", $class, $semester, $subjects_str, $teacher_id);
        if ($stmt->execute()) {
            echo "Information updated successfully!";
        } else {
            echo "Error updating information: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

// Close database connection
$conn->close();

// Redirect back to dashboard
header("Location: dashboard.php");
exit;
?>
