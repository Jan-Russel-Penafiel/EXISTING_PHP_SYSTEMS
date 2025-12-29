<?php
// Include database connection
include('db_connection.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // If using Composer

// Send email notification
if ($payment_status == 'Paid') {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com';  // Set mail server
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@example.com';
        $mail->Password = 'your-password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your-email@example.com', 'Electric Bill System');
        $mail->addAddress($row['email'], $row['name']);  // Add customer's email

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Payment Confirmation for Electric Bill';
        $mail->Body    = 'Dear ' . $row['name'] . ',<br>Your bill of $' . number_format($row['bill_amount'], 2) . ' has been paid successfully.';

        $mail->send();
        echo 'Payment confirmation email sent.';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get input values from form
    $name = $_POST['name'];
    $address = $_POST['address'];
    $meter_reading_start = $_POST['meter_reading_start'];
    $meter_reading_end = $_POST['meter_reading_end'];
    $payment_amount = isset($_POST['payment_amount']) ? $_POST['payment_amount'] : 0;

    // Calculate units consumed
    $units_consumed = $meter_reading_end - $meter_reading_start;

    // Calculate the bill (example: $5 per unit)
    $bill_amount = $units_consumed * 5;

    // Determine payment status
    $payment_status = ($payment_amount >= $bill_amount) ? 'Paid' : 'Unpaid';

    // Insert data into the database
    $sql = "INSERT INTO customers (name, address, meter_reading_start, meter_reading_end, units_consumed, bill_amount, payment_status, payment_amount) 
            VALUES ('$name', '$address', '$meter_reading_start', '$meter_reading_end', '$units_consumed', '$bill_amount', '$payment_status', '$payment_amount')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Bill calculated and payment status updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
// After successfully inserting the data
echo "<a href='generate_pdf.php'>Generate PDF Bill</a>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electric Bill System</title>
</head>
<body>
    <h1>Electric Bill Calculation</h1>
    <form action="index.php" method="post">
    <label for="name">Customer Name:</label>
    <input type="text" name="name" id="name" required><br><br>

    <label for="address">Customer Address:</label>
    <input type="text" name="address" id="address" required><br><br>

    <label for="meter_reading_start">Meter Reading Start:</label>
    <input type="number" step="0.01" name="meter_reading_start" id="meter_reading_start" required><br><br>

    <label for="meter_reading_end">Meter Reading End:</label>
    <input type="number" step="0.01" name="meter_reading_end" id="meter_reading_end" required><br><br>

    <label for="payment_amount">Payment Amount (if paid):</label>
    <input type="number" step="0.01" name="payment_amount" id="payment_amount"><br><br>
    

    <input type="submit" value="Calculate Bill">
</form>

</body>
</html>
