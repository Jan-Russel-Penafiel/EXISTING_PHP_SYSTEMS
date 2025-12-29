<?php
include 'config.php';
require 'vendor/autoload.php'; // Add PHPMailer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$overdue_books = $pdo->query("
    SELECT br.id, br.borrow_date, u.name, u.email, b.title, DATEDIFF(CURDATE(), br.borrow_date) AS overdue_days
    FROM borrow_records br
    JOIN users u ON br.user_id = u.id
    JOIN books b ON br.book_id = b.id
    WHERE br.return_date IS NULL AND DATEDIFF(CURDATE(), br.borrow_date) > 14
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($overdue_books as $record) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.example.com';    // Replace with your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'vmctaccollege@gmail.com'; // Replace with SMTP username
        $mail->Password   = 'tqqs fkkh lbuz jbeg';       // Replace with SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('vmctaccollege@gmail.com', 'Library Management');
        $mail->addAddress($record['email'], $record['name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Overdue Book Notification";
        $mail->Body    = "Dear {$record['name']},<br><br>"
                      . "The book '{$record['title']}' is overdue by {$record['overdue_days']} days.<br>"
                      . "Please return it as soon as possible to avoid additional late fees.<br><br>"
                      . "Thank you,<br>Library Management";
        $mail->AltBody = strip_tags($mail->Body);

        $mail->send();
        echo "Notification sent to {$record['email']}\n";
    } catch (Exception $e) {
        echo "Failed to send notification to {$record['email']}: {$mail->ErrorInfo}\n";
    }
}

echo "Overdue notifications process completed.\n";
