<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

if (isset($_GET['schedule_id'])) {
    $id = $_GET['schedule_id'];
    
    $stmt = $conn->prepare("SELECT s.*, e.name as employee_name 
                           FROM schedules s 
                           JOIN employees e ON s.employee_id = e.id 
                           WHERE s.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedule = $result->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($schedule);
}
?> 