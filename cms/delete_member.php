<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: members.php");
    exit();
}

$member_id = $_GET['id'];

try {
    $conn->beginTransaction();
    
    // First delete related records (certificates and attendance)
    $stmt = $conn->prepare("DELETE FROM certificates WHERE member_id = ?");
    $stmt->execute([$member_id]);
    
    $stmt = $conn->prepare("DELETE FROM event_attendance WHERE member_id = ?");
    $stmt->execute([$member_id]);
    
    // Then delete the member
    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$member_id]);
    
    $conn->commit();
    $_SESSION['success'] = "Member deleted successfully!";
} catch(PDOException $e) {
    $conn->rollBack();
    $_SESSION['error'] = "Failed to delete member. Please try again.";
}

header("Location: members.php");
exit();
?> 