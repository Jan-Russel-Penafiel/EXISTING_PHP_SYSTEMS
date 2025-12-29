<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

if (isset($_GET['review_id'])) {
    $id = $_GET['review_id'];
    
    $stmt = $conn->prepare("SELECT pr.*, e.name as employee_name 
                           FROM performance_reviews pr 
                           JOIN employees e ON pr.employee_id = e.id 
                           WHERE pr.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $review = $result->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($review);
}
?> 