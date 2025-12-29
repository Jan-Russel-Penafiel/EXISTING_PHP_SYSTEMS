<?php
require_once '../config/database.php';

// Function to send SMS using a hypothetical SMS gateway
function sendSMS($phone_number, $message) {
    // Replace with your actual SMS gateway API credentials
    $api_key = 'your_api_key';
    $api_secret = 'your_api_secret';
    
    // This is a placeholder for actual SMS sending logic
    // You would typically use cURL or an SDK provided by your SMS service provider
    
    // Example using cURL:
    $url = 'https://api.smsgateway.com/send';
    $data = array(
        'api_key' => $api_key,
        'api_secret' => $api_secret,
        'to' => $phone_number,
        'message' => $message
    );
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    // Log SMS sending attempt
    logSMSNotification($phone_number, $message, $response);
    
    return $response;
}

// Function to send approval notification
function sendApprovalSMS($application_id) {
    global $conn;
    
    // Get application and applicant details
    $stmt = $conn->prepare("
        SELECT 
            u.phone_number,
            u.username,
            j.title as job_title
        FROM applications a
        JOIN users u ON a.applicant_id = u.user_id
        JOIN job_posts j ON a.job_id = j.job_id
        WHERE a.application_id = ?
    ");
    $stmt->execute([$application_id]);
    $data = $stmt->fetch();
    
    if ($data) {
        $message = "Dear {$data['username']}, your application for the position of {$data['job_title']} has been approved. Please check your email for further instructions.";
        return sendSMS($data['phone_number'], $message);
    }
    return false;
}

// Function to send interview notification
function sendInterviewSMS($application_id, $schedule_date, $location) {
    global $conn;
    
    // Get applicant details
    $stmt = $conn->prepare("
        SELECT 
            u.phone_number,
            u.username,
            j.title as job_title
        FROM applications a
        JOIN users u ON a.applicant_id = u.user_id
        JOIN job_posts j ON a.job_id = j.job_id
        WHERE a.application_id = ?
    ");
    $stmt->execute([$application_id]);
    $data = $stmt->fetch();
    
    if ($data) {
        $formatted_date = date('F j, Y g:i A', strtotime($schedule_date));
        $message = "Dear {$data['username']}, your interview for {$data['job_title']} has been scheduled for {$formatted_date} at {$location}. Please arrive 15 minutes early.";
        return sendSMS($data['phone_number'], $message);
    }
    return false;
}

// Function to log SMS notifications
function logSMSNotification($phone_number, $message, $response) {
    global $conn;
    
    $stmt = $conn->prepare("
        INSERT INTO sms_logs (
            phone_number,
            message,
            response,
            sent_at
        ) VALUES (?, ?, ?, CURRENT_TIMESTAMP)
    ");
    
    $stmt->execute([
        $phone_number,
        $message,
        $response
    ]);
}
?> 