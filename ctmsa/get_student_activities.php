<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'manager'])) {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}

$user_id = filter_input(INPUT_GET, 'user_id', FILTER_SANITIZE_NUMBER_INT);

$stmt = $conn->prepare("
    SELECT * FROM student_activities 
    WHERE user_id = ? 
    ORDER BY activity_date DESC
");
$stmt->execute([$user_id]);
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($activities); 