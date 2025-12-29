<?php
require_once "phpqrcode/qrlib.php"; // Path to the PHP QR Code library

// Data to encode (Student Registration ID or Event ID)
$registration_id = $_GET['registration_id']; // Passed via URL

// Generate QR code
QRcode::png("https://yourwebsite.com/attendance.php?registration_id=$registration_id", "attendance_qr.png");

// Display the QR Code
echo '<img src="attendance_qr.png">';
?>
