<?php
include 'db.php';

header('Content-Type: application/json');

try {
    // Check if ID is provided
    if (!isset($_GET['id'])) {
        throw new Exception('No ID provided');
    }

    $id = (int)$_GET['id'];
    
    // Prepare and execute delete statement
    $stmt = $pdo->prepare('DELETE FROM motor_parts WHERE id = ?');
    $result = $stmt->execute([$id]);
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Part deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Part not found or already deleted']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
