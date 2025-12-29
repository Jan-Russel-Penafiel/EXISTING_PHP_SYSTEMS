<?php
// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to check if time slot is available
function isTimeSlotAvailable($conn, $date, $time, $service_id) {
    $query = "SELECT * FROM appointments 
              WHERE appointment_date = ? 
              AND appointment_time = ? 
              AND status != 'cancelled'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $date, $time);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) === 0;
}

// Function to get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'warning';
        case 'confirmed':
            return 'success';
        case 'cancelled':
            return 'danger';
        default:
            return 'secondary';
    }
}

// Function to format currency
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

// Function to get available time slots
function getAvailableTimeSlots($conn, $date, $service_id) {
    $available_slots = array();
    $start_time = strtotime('09:00');
    $end_time = strtotime('17:00');
    $interval = 30 * 60; // 30 minutes
    
    for ($time = $start_time; $time <= $end_time; $time += $interval) {
        $time_slot = date('H:i:s', $time);
        if (isTimeSlotAvailable($conn, $date, $time_slot, $service_id)) {
            $available_slots[] = $time_slot;
        }
    }
    
    return $available_slots;
}

// Function to send email notification
function sendEmailNotification($to, $subject, $message) {
    $headers = "From: noreply@appointmentsystem.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Function to generate appointment reference number
function generateReferenceNumber() {
    return 'APT-' . date('Ymd') . '-' . substr(uniqid(), -5);
}
?>