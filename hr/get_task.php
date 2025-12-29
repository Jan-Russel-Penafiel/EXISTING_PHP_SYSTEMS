<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

if (isset($_GET['task_id'])) {
    $id = $_GET['task_id'];
    
    $stmt = $conn->prepare("SELECT t.*, e.name as employee_name 
                           FROM tasks t 
                           JOIN employees e ON t.employee_id = e.id 
                           WHERE t.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($task);
}
?> 