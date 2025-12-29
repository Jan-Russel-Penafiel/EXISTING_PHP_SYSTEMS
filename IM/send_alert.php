<?php
session_start();
include("database_connection.php");
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $idNumber = $_POST['id_number'];
    $studentNum = $_POST['student_num'];
    $alertMessage = $_POST['alert_message'];

    sendAlertEmail($email, $firstName, $lastName, $idNumber, $studentNum, $alertMessage);

    // Redirect back to the alerts page with a success message
    $_SESSION['success_message'] = "Alert sent successfully to $firstName $lastName.";
    header("Location: alert.php"); // Change to your alert page
    exit();
}

function sendAlertEmail($email, $firstName, $lastName, $idNumber, $studentNum, $alertMessage) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'penafielliezl1122@gmail.com';
        $mail->Password = 'jryi njov tqmd ogct'; // Use environment variables in production
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('penafielliezl1122@gmail.com', 'School Clinic Alert');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Alert for $firstName $lastName (Student ID: $idNumber)";
        $mail->Body = nl2br($alertMessage);

        $mail->send();
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    } finally {
        $mail->clearAddresses();
    }
}
?>
