<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payroll_id = $_POST['payroll_id'];
    $status = $_POST['status'];
    
    $check_stmt = $conn->prepare("SELECT status FROM payroll WHERE id = ?");
    $check_stmt->bind_param("i", $payroll_id);
    $check_stmt->execute();
    $check_stmt->bind_result($current_status);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($current_status === 'approved' || $current_status === 'rejected') {
        echo json_encode(['success' => false, 'message' => 'This payroll entry has already been ' . $current_status]);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE payroll SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $payroll_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
}
?> 