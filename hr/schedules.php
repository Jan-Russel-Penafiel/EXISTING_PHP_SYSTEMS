<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle schedule operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // Handle schedule update
        if (isset($_POST['schedule_id']) && !isset($_POST['delete'])) {
            if (!isset($_POST['employee_id'], $_POST['shift_start'], $_POST['shift_end'])) {
                throw new Exception('Missing required fields');
            }
            
            $id = $_POST['schedule_id'];
            $employee_id = $_POST['employee_id'];
            $shift_start = $_POST['shift_start'];
            $shift_end = $_POST['shift_end'];
            
            // Validate shift times
            if (strtotime($shift_end) <= strtotime($shift_start)) {
                throw new Exception('Shift end time must be after start time');
            }
            
            $stmt = $conn->prepare("UPDATE schedules SET employee_id=?, shift_start=?, shift_end=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("issi", $employee_id, $shift_start, $shift_end, $id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
        }
        
        // Handle schedule delete
        if (isset($_POST['delete']) && isset($_POST['schedule_id'])) {
            $id = $_POST['schedule_id'];
            
            $stmt = $conn->prepare("DELETE FROM schedules WHERE id=?");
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

// Handle GET request for schedule data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['schedule_id'])) {
    header('Content-Type: application/json');
    
    try {
        $id = $_GET['schedule_id'];
        
        $stmt = $conn->prepare("SELECT s.*, e.name as employee_name 
                               FROM schedules s 
                               JOIN employees e ON s.employee_id = e.id 
                               WHERE s.id=?");
        if (!$stmt) {
            throw new Exception($conn->error);
        }
        
        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }
        
        $result = $stmt->get_result();
        $schedule = $result->fetch_assoc();
        
        if (!$schedule) {
            throw new Exception('Schedule not found');
        }
        
        echo json_encode($schedule);
        exit();
        
    } catch (Exception $e) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

// Redirect to employee.php with schedules tab active
header('Location: employee.php#schedules');
exit();
?> 