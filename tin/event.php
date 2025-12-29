<?php
// Include the PHPMailer class
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Make sure to include the Composer autoloader (or manual download if not using Composer)
require 'vendor/autoload.php';

// Database connection details
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "0922";   // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted to insert data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventName = $_POST['event_name'];
    $eventDate = $_POST['date'];
    $eventTime = $_POST['time'];
    $eventVenue = $_POST['venue'];

    // Insert the event data into the database
    $sql = "INSERT INTO events (event_name, date, time, venue) VALUES ('$eventName', '$eventDate', '$eventTime', '$eventVenue')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Event successfully added!</div>";
        
        // Send email to students after event is added
        sendEventEmail($eventName, $eventDate, $eventTime, $eventVenue);
    } else {
        echo "<div class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

// Close the connection
$conn->close();

// Function to send event email to students
function sendEventEmail($eventName, $eventDate, $eventTime, $eventVenue) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host = 'smtp.gmail.com';                               // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                       // Enable SMTP authentication
        $mail->Username = 'penafielliezl1122@gmail.com';              // Your Gmail address
        $mail->Password = 'jryi njov tqmd ogct';                     // Your Gmail app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;           // Enable TLS encryption
        $mail->Port = 587;                                            // TCP port to connect to

        // Recipients
        $mail->setFrom('penafielliezl1122@gmail.com', 'Event Organizer');
        
        // Fetch student emails from the database (example query)
        $conn = new mysqli('localhost', 'root', '0922', 'e_event');  // Database connection
        $studentQuery = "SELECT gmail FROM student_acc ";  // Query to get student emails
        $studentResult = $conn->query($studentQuery);

        // Loop through student emails and send the email
        while ($student = $studentResult->fetch_assoc()) {
            $mail->addAddress($student['gmail']);  // Add each student email
            
            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = 'Upcoming Event: ' . $eventName;
            $mail->Body    = "Dear Student,<br><br>We are excited to announce an upcoming event:<br>
                              <strong>Event Name:</strong> $eventName<br>
                              <strong>Date:</strong> $eventDate<br>
                              <strong>Time:</strong> $eventTime<br>
                              <strong>Venue:</strong> $eventVenue<br><br>
                              We hope to see you there!<br><br>Best regards,<br>Your Event Organizer";

            // Send the email
            $mail->send();
            $mail->clearAddresses();  // Clear the previous address for the next one
        }
        echo "<div class='success-message'>Event email sent to all students.</div>";
    } catch (Exception $e) {
        echo "<div class='error-message'>Email could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
    }
}
?>

<!-- HTML form to insert an event -->
<div class="form-container">
    <h2>Insert New Event</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="event_name">Event Name:</label>
            <input type="text" id="event_name" name="event_name" required>
        </div>

        <div class="form-group">
            <label for="date">Event Date:</label>
            <input type="date" id="date" name="date" required>
        </div>

        <div class="form-group">
            <label for="time">Event Time:</label>
            <input type="time" id="time" name="time" required>
        </div>

        <div class="form-group">
            <label for="venue">Event Venue:</label>
            <input type="text" id="venue" name="venue" required>
        </div>

        <button type="submit" class="submit-button">Add Event</button>
        
    </form>
 <!-- Button to return to the dashboard -->
 <a href="display_event.php" class="submit-button">Back</a>
</div>

<style>
    /* Overall Body Styling */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f7fa;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    /* Form Container Styling */
    .form-container {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        width: 400px;
        max-width: 100%;
    }

    /* Heading Styling */
    h2 {
        color: #4CAF50;
        text-align: center;
        margin-bottom: 20px;
    }

    /* Form Group Styling */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 16px;
    }

    .form-group input:focus {
        border-color: #4CAF50;
        outline: none;
    }

    /* Button Styling */
    .submit-button {
        background-color: #4CAF50;
        color: white;
        padding: 14px 20px;
        border: none;
        border-radius: 4px;
        width: 100%;
        cursor: pointer;
        font-size: 16px;
    }

    .submit-button:hover {
        background-color: #45a049;
    }

    /* Success/ Error Message Styling */
    .success-message {
        color: green;
        text-align: center;
        font-weight: bold;
        margin-top: 20px;
    }

    .error-message {
        color: red;
        text-align: center;
        font-weight: bold;
        margin-top: 20px;
    }
</style>
