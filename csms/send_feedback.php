<?php
// Start session
session_start();

// Check if customer is logged in
if (!isset($_SESSION['email'])) {
    echo "Customer not logged in.";
    exit;
}

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // PHPMailer autoload

// Database connection
$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get feedback from form
if (!isset($_POST['feedback']) || empty($_POST['feedback'])) {
    echo "Feedback is required.";
    exit;
}

$feedback = $_POST['feedback'];

// Get customer email from session
$email = $_SESSION['email']; 

// Fetch customer's email from database
$sql = "SELECT email FROM customer WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email); 
$stmt->execute();
$stmt->bind_result($customer_email);
$stmt->fetch();
$stmt->close();

// Check if email is fetched
if (!$customer_email) {
    echo "Customer email not found.";
    exit;
}

// Validate email
if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
    exit;
}

// Email settings
$subject = 'Customer Feedback';
$from_email = 'penafielliezl1122@gmail.com'; 
$from_name = 'Your Restaurant Name';

// Create email body
$feedback_message = '<h2>Customer Feedback</h2>';
$feedback_message .= '<p><strong>From:</strong> ' . htmlspecialchars($customer_email) . '</p>';
$feedback_message .= '<p><strong>Feedback:</strong><br>' . nl2br(htmlspecialchars($feedback)) . '</p>';

// Send email with PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'penafielliezl1122@gmail.com';
    $mail->Password = 'jryi njov tqmd ogct'; // Use environment variables in production
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('penafielliezl1122@gmail.com', 'Sucuano Restaurante');
    $mail->addAddress('penafielliezl1122@gmail.com'); // Send feedback to your email

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $feedback_message;

    $mail->send();
    echo 'Your feedback has been sent successfully.';
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}

$conn->close();
?>
