<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['csrf_token']) || 
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    exit('Unauthorized');
}

$access_token = $_POST['access_token'];

// Store the token securely (implement according to your needs)
// Example using database:
$stmt = $conn->prepare("UPDATE users SET facebook_token = ? WHERE id = ?");
$stmt->bind_param("si", $access_token, $_SESSION['user_id']);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save token']);
}
?> 