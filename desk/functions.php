<?php
function createTicket($conn, $booking_id, $user_id, $schedule_id) {
    try {
        // Debug: Show table structure
        try {
            $table_info = $conn->query("SHOW CREATE TABLE tickets");
            $table_def = $table_info->fetch(PDO::FETCH_ASSOC);
            error_log("Tickets table structure: " . print_r($table_def, true));
        } catch (Exception $e) {
            error_log("Failed to get table structure: " . $e->getMessage());
        }

        // First verify the booking exists and get schedule_id
        $check_booking = $conn->prepare("SELECT schedule_id FROM bookings WHERE booking_id = ? AND user_id = ?");
        $check_booking->execute([$booking_id, $user_id]);
        $booking = $check_booking->fetch();
        
        if (!$booking) {
            error_log("Booking verification failed for booking_id=$booking_id and user_id=$user_id");
            return false;
        }
        
        // Use schedule_id from booking
        $schedule_id = $booking['schedule_id'];
        
        // Generate a unique ticket number
        $ticket_number = 'TKT' . date('Ymd') . rand(1000, 9999);
        
        // Debug logging
        error_log("Creating ticket with: booking_id=$booking_id, user_id=$user_id, schedule_id=$schedule_id, ticket_number=$ticket_number");
        
        // Try a simpler insert first
        try {
            $stmt = $conn->prepare("
                INSERT INTO tickets (ticket_number, booking_id, user_id, schedule_id, status) 
                VALUES (?, ?, ?, ?, 'active')
            ");
            
            $success = $stmt->execute([
                $ticket_number,
                $booking_id,
                $user_id,
                $schedule_id
            ]);
            
            if (!$success) {
                $error = $stmt->errorInfo();
                error_log("Ticket insert failed: " . print_r($error, true));
                return false;
            }
            
            $ticket_id = $conn->lastInsertId();
            error_log("Successfully created ticket with ID: $ticket_id");
            return $ticket_id;
            
        } catch (PDOException $e) {
            error_log("Ticket insert PDO Error: " . $e->getMessage());
            error_log("Error Code: " . $e->getCode());
            error_log("SQL State: " . $e->errorInfo[0]);
            return false;
        }
        
    } catch (PDOException $e) {
        error_log("Ticket Creation PDO Error: " . $e->getMessage());
        error_log("Error Code: " . $e->getCode());
        error_log("SQL State: " . $e->errorInfo[0]);
        return false;
    } catch (Exception $e) {
        error_log("Ticket Creation General Error: " . $e->getMessage());
        return false;
    }
}