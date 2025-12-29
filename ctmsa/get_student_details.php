<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}

$user_id = filter_input(INPUT_GET, 'user_id', FILTER_SANITIZE_NUMBER_INT);

$stmt = $conn->prepare("
    SELECT u.*, tp.full_name, tp.department, tp.created_at
    FROM users u 
    LEFT JOIN training_profiles tp ON u.user_id = tp.user_id 
    WHERE u.user_id = ? AND u.role = 'student'
");
$stmt->execute([$user_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($student); 