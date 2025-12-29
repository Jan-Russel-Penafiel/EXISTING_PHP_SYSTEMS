<?php
require_once 'config.php';
header('Content-Type: application/json');

$bookings = $conn->query("SELECT booking_id, status, payment_status FROM bookings 
                         WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)")
                 ->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($bookings);
?>