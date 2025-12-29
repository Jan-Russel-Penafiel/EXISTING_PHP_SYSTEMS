<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle task operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // Handle task update
        if (isset($_POST['task_id']) && !isset($_POST['delete'])) {
            if (!isset($_POST['title'], $_POST['status'], $_POST['due_date'])) {
                throw new Exception('Missing required fields');
            }
            
            $id = $_POST['task_id'];
            $title = $_POST['title'];
            $description = $_POST['description'] ?? '';
            $status = $_POST['status'];
            $due_date = $_POST['due_date'];
            
            $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, status=?, due_date=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("ssssi", $title, $description, $status, $due_date, $id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
        }
        
        // Handle task delete
        if (isset($_POST['delete']) && isset($_POST['task_id'])) {
            $id = $_POST['task_id'];
            
            $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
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

// Handle GET request for task data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['task_id'])) {
    header('Content-Type: application/json');
    
    try {
        $id = $_GET['task_id'];
        
        $stmt = $conn->prepare("SELECT t.*, e.name as employee_name 
                               FROM tasks t 
                               JOIN employees e ON t.employee_id = e.id 
                               WHERE t.id=?");
        if (!$stmt) {
            throw new Exception($conn->error);
        }
        
        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }
        
        $result = $stmt->get_result();
        $task = $result->fetch_assoc();
        
        if (!$task) {
            throw new Exception('Task not found');
        }
        
        echo json_encode($task);
        exit();
        
    } catch (Exception $e) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

// If no specific operation is requested, redirect to employee.php with tasks tab active
header('Location: employee.php#tasks');
exit();
?> 