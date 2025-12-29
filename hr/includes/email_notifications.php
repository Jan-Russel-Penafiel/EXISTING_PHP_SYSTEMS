<?php
$autoloadFile = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadFile)) {
    die("Autoloader not found at: " . $autoloadFile);
}



require_once $autoloadFile;

// Add debug information
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    die("PHPMailer class not found. Please ensure the library is properly installed via Composer.");
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendStatusUpdateNotification($application) {
    try {
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'sksuisulanschoolclinic@gmail.com';  // Replace with your email
        $mail->Password = 'ukti coep ddhn tzhh'; // Your Gmail password or app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('sksuisulanschoolclinic@gmail.com', 'HR Department');
        $mail->addAddress($application['email'], $application['name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Application Status Update - ' . $application['job_title'];
        
        // Email body
        $status = ucfirst($application['status']);
        $body = "
            <p>Dear {$application['name']},</p>
            
            <p>Your application for the position of <strong>{$application['job_title']}</strong> 
               has been updated to: <strong>{$status}</strong></p>
            
            <p>Position Details:</p>
            <ul>
                <li>Department: {$application['department']}</li>
                <li>Position: {$application['job_title']}</li>
            </ul>";
            
        if ($application['status'] === 'approved') {
            $body .= "<p>Congratulations! We will contact you soon with further details.</p>";
        } elseif ($application['status'] === 'rejected') {
            $body .= "<p>We appreciate your interest in our company and wish you success in your job search.</p>";
        }
        
        $body .= "
            <p>Best regards,<br>
            HR Department</p>";
            
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
        return false;
    }
}

function sendApplicationNotification($applicationData) {
    try {
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sksuisulanschoolclinic@gmail.com'; // Your Gmail address
        $mail->Password = 'ukti coep ddhn tzhh'; // Your Gmail password or app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('sksuisulanschoolclinic@gmail.com', 'HR Department');
        $mail->addAddress('sksuisulanschoolclinic@gmail.com', 'HR Team'); // Send to HR team

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Job Application - ' . $applicationData['job_title'];
        
        $body = "
            <h2>New Job Application Received</h2>
            
            <h3>Position Details:</h3>
            <ul>
                <li>Position: {$applicationData['job_title']}</li>
                <li>Department: {$applicationData['department']}</li>
            </ul>
            
            <h3>Applicant Information:</h3>
            <ul>
                <li>Name: {$applicationData['name']}</li>
                <li>Email: {$applicationData['email']}</li>
                <li>Phone: {$applicationData['phone']}</li>
            </ul>
            
            <h3>Cover Letter:</h3>
            <div style='background: #f5f5f5; padding: 15px; margin: 10px 0;'>
                " . nl2br(htmlspecialchars($applicationData['cover_letter'])) . "
            </div>";
            
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
        return false;
    }
} 