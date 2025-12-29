<?php
function log_activity($conn, $activity_type, $description, $user_id = null) {
    $stmt = $conn->prepare("INSERT INTO activities (activity_type, description, user_id) VALUES (?, ?, ?)");
    return $stmt->execute([$activity_type, $description, $user_id]);
} 