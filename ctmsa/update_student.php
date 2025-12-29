<?php
session_start();
require_once '../config/database.php';

// Ensure we're sending JSON response
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    http_response_code(403);
    exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

try {
    // Validate required fields
    if (!isset($_POST['user_id']) || !isset($_POST['full_name']) || !isset($_POST['email']) || !isset($_POST['department'])) {
        throw new Exception('Missing required fields');
    }

    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_SANITIZE_NUMBER_INT);
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);

    // Additional validation
    if (!$user_id || !$full_name || !$email) {
        throw new Exception('Invalid input data');
    }

    $conn->beginTransaction();

    // Update users table
    $stmt = $conn->prepare("
        UPDATE users 
        SET email = ? 
        WHERE user_id = ?
    ");
    $stmt->execute([$email, $user_id]);

    // Update training_profiles table
    $stmt = $conn->prepare("
        UPDATE training_profiles 
        SET full_name = ?, department = ? 
        WHERE user_id = ?
    ");
    $stmt->execute([$full_name, $department, $user_id]);

    $conn->commit();
    exit(json_encode(['success' => true]));

} catch (PDOException $e) {
    $conn->rollBack();
    http_response_code(500);
    error_log($e->getMessage()); // Log the actual error
    exit(json_encode(['success' => false, 'message' => 'Database error occurred']));
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    http_response_code(400);
    exit(json_encode(['success' => false, 'message' => $e->getMessage()]));
} 