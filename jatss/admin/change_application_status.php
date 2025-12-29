<?php
session_start();
require_once '../config/database.php';

// Ensure the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Check if application ID and new status are provided
if (!isset($_POST['application_id'], $_POST['new_status']) || !is_numeric($_POST['application_id'])) {
    header('Location: view_applications.php');
    exit();
}

$application_id = $_POST['application_id'];
$new_status = $_POST['new_status'];

// Validate the status
$valid_statuses = ['pending', 'under_review', 'approved', 'rejected'];
if (!in_array($new_status, $valid_statuses)) {
    header('Location: view_applications.php');
    exit();
}

// Update the application status in the database
$stmt = $conn->prepare("
    UPDATE job_applications 
    SET status = :new_status 
    WHERE application_id = :application_id
");
$stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
$stmt->bindParam(':application_id', $application_id, PDO::PARAM_INT);

if ($stmt->execute()) {
    // Redirect to the application details page after updating the status
    header('Location: view_application_detail.php?id=' . $application_id);
    exit();
} else {
    // If the update failed, redirect back with an error
    header('Location: view_applications.php?error=failed_to_update');
    exit();
}
?>
