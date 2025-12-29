<?php
class Notification {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function sendNotification($user_id, $message, $type) {
        $sql = "INSERT INTO notifications (user_id, message, type, created_at) 
                VALUES (?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $user_id, $message, $type);
        return $stmt->execute();
    }
    
    public function getUnreadNotifications($user_id) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = ? AND read_status = 0 
                ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
} 