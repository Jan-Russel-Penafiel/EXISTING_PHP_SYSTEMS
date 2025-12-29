<?php
session_start();
require_once '../config/database.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Make sure PHPMailer is installed via Composer

// Check if user is manager
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../login.php");
    exit();
}

// Fetch all users for recipient selection
$stmt = $conn->query("SELECT user_id, username, email FROM users");
$users = $stmt->fetchAll();

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'efrenjayalacre@gmail.com'; // Replace with your email
        $mail->Password = 'whiv jpqm pnvf rbkv'; // Replace with your password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Get the sender's email from database using the session user_id
        $stmt = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $sender = $stmt->fetch();

        if (!$sender || !$sender['email']) {
            throw new Exception('Sender email not found');
        }

        $mail->setFrom($sender['email'], $_SESSION['username']);
        
        // Recipients
        foreach ($_POST['recipients'] as $recipient_id) {
            $stmt = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
            $stmt->execute([$recipient_id]);
            $recipient = $stmt->fetch();
            $mail->addAddress($recipient['email']);
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $_POST['subject'];
        $mail->Body = $_POST['message'];

        $mail->send();
        
        // Log the message in database
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, subject, message, sent_at) 
                               VALUES (?, ?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], $_POST['subject'], $_POST['message']]);
        
        $message_id = $conn->lastInsertId();
        
        // Log recipients
        $stmt = $conn->prepare("INSERT INTO message_recipients (message_id, recipient_id) VALUES (?, ?)");
        foreach ($_POST['recipients'] as $recipient_id) {
            $stmt->execute([$message_id, $recipient_id]);
        }
        
        header("Location: send.php?success=1");
        exit();
        
    } catch (Exception $e) {
        $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Send Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .page-header {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .page-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 0;
        }
        
        .message-form {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .form-label {
            color: var(--secondary-color);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 0.75rem;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-send {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }
        
        .btn-send:hover {
            background-color: var(--secondary-color);
        }
        
        .alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .breadcrumb {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Add Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Send Messages</li>
            </ol>
        </nav>

        <!-- Updated Header -->
        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-envelope me-2"></i>Send Training Communications
            </h2>
        </div>
        
        <div class="message-form">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>Message sent successfully!
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-users me-2"></i>Recipients
                    </label>
                    <select name="recipients[]" class="form-control" multiple required>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['user_id']; ?>">
                                <?php echo htmlspecialchars($user['username']); ?> 
                                (<?php echo htmlspecialchars($user['email']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple recipients</small>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-heading me-2"></i>Subject
                    </label>
                    <input type="text" name="subject" class="form-control" required 
                           placeholder="Enter message subject">
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-comment-alt me-2"></i>Message Content
                    </label>
                    <textarea name="message" class="form-control" rows="6" required 
                              placeholder="Type your message here..."></textarea>
                </div>
                
                <div class="text-end">
                    <button type="submit" name="send_message" class="btn btn-primary btn-send">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 