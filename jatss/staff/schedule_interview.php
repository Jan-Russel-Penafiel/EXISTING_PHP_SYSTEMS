<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../login.php');
    exit();
}

$application_id = isset($_GET['id']) ? $_GET['id'] : null;

// Get application details
$stmt = $conn->prepare("
    SELECT 
        a.*,
        u.username as applicant_name,
        u.phone_number,
        j.title as job_title
    FROM applications a
    JOIN users u ON a.applicant_id = u.user_id
    JOIN job_posts j ON a.job_id = j.job_id
    WHERE a.application_id = ?
");
$stmt->execute([$application_id]);
$application = $stmt->fetch();

// Handle interview scheduling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO interviews (
                application_id, 
                schedule_date, 
                location,
                interviewer_id,
                notes,
                status
            ) VALUES (?, ?, ?, ?, ?, 'scheduled')
        ");
        
        $stmt->execute([
            $application_id,
            $_POST['schedule_date'],
            $_POST['location'],
            $_SESSION['user_id'],
            $_POST['notes']
        ]);
        
        // Send SMS notification
        require_once '../includes/sms_notification.php';
        sendInterviewSMS($application_id, $_POST['schedule_date'], $_POST['location']);
        
        header('Location: review_applications.php');
        exit();
    } catch (Exception $e) {
        $error = "Failed to schedule interview. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Interview</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="review_applications.php">Review Applications</a>
        <a href="verify_documents.php">Verify Documents</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Schedule Interview</h2>
        
        <div class="application-info">
            <h3><?php echo htmlspecialchars($application['job_title']); ?></h3>
            <p>Applicant: <?php echo htmlspecialchars($application['applicant_name']); ?></p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="schedule-form">
            <form method="POST">
                <div class="form-group">
                    <label>Interview Date and Time:</label>
                    <input type="datetime-local" name="schedule_date" required>
                </div>
                
                <div class="form-group">
                    <label>Location:</label>
                    <input type="text" name="location" required 
                           placeholder="Enter interview location or video call link">
                </div>
                
                <div class="form-group">
                    <label>Additional Notes:</label>
                    <textarea name="notes" rows="3" 
                            placeholder="Enter any special instructions or requirements"></textarea>
                </div>
                
                <button type="submit" class="btn-submit">Schedule Interview</button>
            </form>
        </div>
        
        <!-- Interview History -->
        <div class="interview-history">
            <h3>Previous Interviews</h3>
            <?php
            $stmt = $conn->prepare("
                SELECT * FROM interviews 
                WHERE application_id = ? 
                ORDER BY schedule_date DESC
            ");
            $stmt->execute([$application_id]);
            $interviews = $stmt->fetchAll();
            
            if ($interviews): ?>
                <div class="interview-list">
                    <?php foreach ($interviews as $interview): ?>
                        <div class="interview-item">
                            <div class="interview-date">
                                <?php echo date('F j, Y g:i A', strtotime($interview['schedule_date'])); ?>
                            </div>
                            <div class="interview-status">
                                Status: <?php echo ucfirst($interview['status']); ?>
                            </div>
                            <div class="interview-notes">
                                <?php echo htmlspecialchars($interview['notes']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No previous interviews scheduled.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 