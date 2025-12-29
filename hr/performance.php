<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle performance review operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // Handle review update
        if (isset($_POST['review_id']) && !isset($_POST['delete'])) {
            if (!isset($_POST['employee_id'], $_POST['rating'], $_POST['comments'])) {
                throw new Exception('Missing required fields');
            }
            
            $id = $_POST['review_id'];
            $employee_id = $_POST['employee_id'];
            $rating = $_POST['rating'];
            $comments = $_POST['comments'];
            $review_date = date('Y-m-d');
            
            // Validate rating
            if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
                throw new Exception('Rating must be between 1 and 5');
            }
            
            $stmt = $conn->prepare("UPDATE performance_reviews 
                                   SET employee_id=?, rating=?, comments=?, review_date=? 
                                   WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("iissi", $employee_id, $rating, $comments, $review_date, $id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
        }
        
        // Handle review delete
        if (isset($_POST['delete']) && isset($_POST['review_id'])) {
            $id = $_POST['review_id'];
            
            $stmt = $conn->prepare("DELETE FROM performance_reviews WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

// Handle GET request for performance review data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['review_id'])) {
    header('Content-Type: application/json');
    
    try {
        $id = $_GET['review_id'];
        
        $stmt = $conn->prepare("SELECT pr.*, e.name as employee_name 
                               FROM performance_reviews pr 
                               JOIN employees e ON pr.employee_id = e.id 
                               WHERE pr.id=?");
        if (!$stmt) {
            throw new Exception($conn->error);
        }
        
        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }
        
        $result = $stmt->get_result();
        $review = $result->fetch_assoc();
        
        if (!$review) {
            throw new Exception('Performance review not found');
        }
        
        echo json_encode($review);
        exit();
        
    } catch (Exception $e) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

// Redirect to employee.php with performance tab active
header('Location: employee.php#performance');
exit();
?> 