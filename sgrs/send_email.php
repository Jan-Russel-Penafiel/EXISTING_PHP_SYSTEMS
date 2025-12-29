<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  // Adjust the path if necessary

// Get the data from the AJAX request
$data = json_decode(file_get_contents("php://input"), true);
$student_email = $data['student_email'];
$parent_email = $data['parent_email'];
$student_name = $data['student_name'];
$final_score = $data['final_score'];

// Create a new PHPMailer instance
$mail = new PHPMailer(true);
try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com';  // Set the SMTP server (e.g., 'smtp.gmail.com' for Gmail)
    $mail->SMTPAuth = true;
    $mail->Username = 'penafielliezl1122@gmail.com';
    $mail->Password = 'jryi njov tqmd ogct'; // Use environment variables in production
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('penafielliezl1122@example.com', 'Teacher');
    $mail->addAddress($student_email);     // Add the student email
    $mail->addAddress($parent_email);      // Add the parent email

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Low Score Alert for ' . $student_name;
    $mail->Body    = 'Dear ' . $student_name . ',<br><br>' .
                     'Your final score for this semester is ' . $final_score . '%. ' .
                     'Please review your performance and contact your teacher if you have any concerns.<br><br>' .
                     'Sincerely,<br>Teacher';

    // Send the email
    $mail->send();

    // Send a response to the AJAX call
    echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error sending email: ' . $mail->ErrorInfo]);
}
?>
