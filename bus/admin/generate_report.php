<?php
require_once '../config/database.php';
require_once '../vendor/autoload.php'; // For PDF generation

class ReportGenerator {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function generatePassengerReport($start_date, $end_date) {
        $sql = "SELECT 
                    b.bus_number,
                    r.route_name,
                    COUNT(t.transaction_id) as total_passengers,
                    SUM(t.amount) as total_revenue
                FROM transactions t
                JOIN buses b ON t.bus_id = b.bus_id
                JOIN routes r ON b.route_id = r.route_id
                WHERE t.transaction_date BETWEEN ? AND ?
                GROUP BY b.bus_id, r.route_id";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function generateTimeReport($date) {
        $sql = "SELECT 
                    b.bus_number,
                    r.route_name,
                    s.departure_time,
                    s.arrival_time,
                    TIMEDIFF(s.arrival_time, s.departure_time) as journey_time
                FROM schedules s
                JOIN buses b ON s.bus_id = b.bus_id
                JOIN routes r ON b.route_id = r.route_id
                WHERE DATE(s.departure_time) = ?";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
} 