<?php
// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve student emails
$query = "SELECT Email FROM students"; // Assuming 'students' table contains student email addresses
$result = $conn->query($query);

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_emails'])) {
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';  // Set the SMTP server to send through
        $mail->SMTPAuth   = true;
        $mail->Username   = 'penafielliezl1122@gmail.com';                 // SMTP username
        $mail->Password   = 'jryi njov tqmd ogct';                        // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption, if needed
        $mail->Port       = 587;                                    // TCP port to connect to

        // Email content
        $mail->setFrom('penafielliezl1122@gmail.com', 'Your School Name');
        $mail->isHTML(true);  // Set email format to HTML
        $mail->Subject = 'New Assignment/Activity/Quiz for You';

        while ($row = $result->fetch_assoc()) {
            $email = $row['Email'];
            $mail->addAddress($email);     // Add recipient

            // Content
            $mail->Body    = '<h1>Hello Student,</h1>
                            <p>We have assigned a new activity/quiz/assignment for you.</p>
                            <p>Please download the attached file for details.</p>';

            // Check if a file was uploaded (but allow it to be null)
            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
                $fileTmpPath = $_FILES['attachment']['tmp_name'];
                $fileName = $_FILES['attachment']['name'];
                $fileSize = $_FILES['attachment']['size'];
                $fileType = $_FILES['attachment']['type'];

                // Validate file size (optional, e.g., max 10MB)
                if ($fileSize < 10485760) {
                    // Attach the uploaded file
                    $mail->addAttachment($fileTmpPath, $fileName);
                } else {
                    echo "File is too large. Please upload a file under 10MB.";
                    exit;
                }
            }

            // Send the email
            $mail->send();
            $mail->clearAddresses();  // Clear recipient list to prevent duplicate emails
        }

        echo 'Emails sent successfully!';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Activities Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Base styles */
        body {
            font-family: 'Crimson Text', 'Garamond', serif;
            background: #f8f9fa;
            color: #2c3e50;
        }

        /* Sidebar styles - copied from dashboard.php */
        .sidebar {
            background: linear-gradient(180deg, #1a237e 0%, #283593 100%);
            width: 300px;
            height: 100vh;
            padding: 30px 0;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .sidebar h3 {
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.4rem;
            padding: 0 30px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            margin: 4px 0;
        }

        /* Content area styles */
        .content {
            margin-left: 300px;
            padding: 40px;
            min-height: 100vh;
            background: #f8f9fa;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        /* Form styles */
        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #14274e;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #14274e;
            box-shadow: 0 0 0 2px rgba(20, 39, 78, 0.1);
            outline: none;
        }

        /* Submit button style */
        button[type="submit"] {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: pointer;
            width: auto;
            min-width: 200px;
            margin: 20px auto;
            display: block;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        /* Responsive styles */
        @media (max-width: 1024px) {
            .sidebar {
                width: 260px;
            }
            
            .content {
                margin-left: 260px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="text-align: center;">Dashboard Menu</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="grading.html"><i class="ri-draft-line"></i> Rubrics Grading</a>
        <a href="display_student.php"><i class="ri-user-line"></i> Students</a>
        <a href="lesson_plan.php"><i class="ri-book-open-line"></i> Lesson Plan</a>
        <a href="rubrics.php"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2 style="text-align: center; margin-bottom: 30px; font-size: 2rem; color: #1a237e;">Send Activity, Quiz, or Assignment</h2>
            
            <form action="activities.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Activity Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date" required>
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <select name="type" id="type">
                        <option value="Activity">Activity</option>
                        <option value="Quiz">Quiz</option>
                        <option value="Assignment">Assignment</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="attachment">Attach File (Optional)</label>
                    <input type="file" name="attachment" id="attachment">
                </div>
                <button type="submit" name="send_emails">Send Emails</button>
            </form>
        </div>
    </div>
</body>
</html>
