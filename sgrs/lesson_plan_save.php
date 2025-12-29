<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$teacher_id = $_SESSION['teacher_id'];

// Handle lesson data from form submission
$lesson_title = $_POST['lesson_title'];
$lesson_date = $_POST['lesson_date'];
$lesson_description = $_POST['lesson_description'];
$lesson_id = isset($_POST['lesson_id']) ? $_POST['lesson_id'] : null;

// Validate lesson date (ensure it's not in the past)
$current_date = date('Y-m-d');
if ($lesson_date < $current_date) {
    echo "Lesson date cannot be in the past.";
    exit;
}

// Handle file upload for resources
$resources = null;
if (isset($_FILES['resources']) && $_FILES['resources']['error'] == 0) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["resources"]["name"]);
    if (move_uploaded_file($_FILES["resources"]["tmp_name"], $target_file)) {
        $resources = $target_file;
    }
}

if ($lesson_id) {
    // Update existing lesson plan
    $stmt = $conn->prepare("UPDATE lesson_plans SET lesson_title = ?, lesson_date = ?, lesson_description = ?, resources = ?, updated_at = NOW() WHERE id = ? AND teacher_id = ?");
    $stmt->bind_param("ssssii", $lesson_title, $lesson_date, $lesson_description, $resources, $lesson_id, $teacher_id);
} else {
    // Insert new lesson plan
    $stmt = $conn->prepare("INSERT INTO lesson_plans (teacher_id, lesson_title, lesson_date, lesson_description, resources) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $teacher_id, $lesson_title, $lesson_date, $lesson_description, $resources);
}

$stmt->execute();
header("Location: lesson_plan.php");
exit;
