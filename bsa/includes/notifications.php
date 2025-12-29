function sendNotification($conn, $passenger_id, $type, $message) {
    $stmt = $conn->prepare("
        INSERT INTO notifications (passenger_id, type, message, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    return $stmt->execute([$passenger_id, $type, $message]);
}

function getUnreadNotificationCount($conn, $passenger_id) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) FROM notifications 
        WHERE passenger_id = ? AND is_read = 0
    ");
    $stmt->execute([$passenger_id]);
    return $stmt->fetchColumn();
} 