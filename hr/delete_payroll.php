<?php
require_once 'db.php';

// Ensure no output before headers
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payroll_id'])) {
    try {
        $payroll_id = intval($_POST['payroll_id']);
        
        // Check if payroll is approved
        $check_stmt = $conn->prepare("SELECT status FROM payroll WHERE id = ?");
        $check_stmt->bind_param("i", $payroll_id);
        $check_stmt->execute();
        $check_stmt->bind_result($status);
        $check_stmt->fetch();
        $check_stmt->close();
        
        if ($status === 'approved') {
            echo json_encode(['success' => false, 'message' => 'Cannot delete approved payroll entries']);
            exit();
        }
        
        // Delete the payroll entry
        $stmt = $conn->prepare("DELETE FROM payroll WHERE id = ?");
        $stmt->bind_param("i", $payroll_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Payroll deleted successfully']);
        } else {
            throw new Exception($stmt->error);
        }
        $stmt->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
exit();
?> 