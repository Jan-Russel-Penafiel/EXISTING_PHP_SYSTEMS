<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sksuisulanschoolclinic@gmail.com'; // Replace with your Gmail
        $mail->Password = 'ukti coep ddhn tzhh'; // Replace with your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom('sksuisulanschoolclinic@gmail.com', 'Cebu Pacific Help Desk');
        $mail->addAddress($to);

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

function sendPaymentConfirmation($email, $bookingDetails) {
    // First, ensure all required data is available
    if (!isset($bookingDetails['booking_id']) || 
        !isset($bookingDetails['flight_number']) || 
        !isset($bookingDetails['amount']) || 
        !isset($bookingDetails['payment_method']) ||
        !isset($bookingDetails['location_from']) ||
        !isset($bookingDetails['location_to'])) {
        error_log("Missing required booking details for email");
        return false;
    }

    $subject = "Payment Confirmation - Cebu Pacific";
    $body = "
        <h2>Your Ticket</h2>
        <p>Thank you for your payment. Here are your booking details:</p>
        <p>Booking ID: {$bookingDetails['booking_id']}</p>
        <p>Flight Number: {$bookingDetails['flight_number']}</p>
        <p>From: {$bookingDetails['location_from']}</p>
        <p>To: {$bookingDetails['location_to']}</p>
        <p>Amount Paid: ₱" . number_format($bookingDetails['amount'], 2) . "</p>
        <p>Payment Method: {$bookingDetails['payment_method']}</p>
        <p>Date: " . date('Y-m-d H:i:s') . "</p>
        <br>
        <p>Thank you for choosing Cebu Pacific!</p>
    ";
    
    return sendEmail($email, $subject, $body);
}

function sendBookingConfirmation($email, $bookingDetails) {
    $subject = "Booking Confirmation - Cebu Pacific";
    $body = "
        <h2>Booking Confirmation</h2>
        <p>Your booking has been confirmed with the following details:</p>
        <p>Flight Number: {$bookingDetails['flight_number']}</p>
        <p>From: {$bookingDetails['location_from']}</p>
        <p>To: {$bookingDetails['location_to']}</p>
        <p>Departure: {$bookingDetails['departure_date']} {$bookingDetails['departure_time']}</p>
        <p>Amount to Pay: ₱" . number_format($bookingDetails['price'], 2) . "</p>
        <br>
        <p>Please complete your payment to confirm your reservation.</p>
    ";
    
    return sendEmail($email, $subject, $body);
}

function sendTicketUpdate($email, $ticketDetails) {
    $subject = "Ticket Update - Cebu Pacific Help Desk";
    $body = "
        <h2>Ticket Update</h2>
        <p>Your ticket #{$ticketDetails['ticket_id']} has been updated:</p>
        <p>Status: {$ticketDetails['status']}</p>
        <p>Last Update: {$ticketDetails['updated_at']}</p>
        <br>
        <p>If you have any questions, please contact our help desk.</p>
    ";
    
    return sendEmail($email, $subject, $body);
}
?> 