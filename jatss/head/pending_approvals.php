<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'head') {
    header('Location: ../login.php');
    exit();
}

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("
        UPDATE applications 
        SET head_approval_status = ?,
            head_notes = ?,
            head_approved_by = ?,
            head_approved_at = CURRENT_TIMESTAMP
        WHERE application_id = ?
    ");
    
    $stmt->execute([
        $_POST['decision'],
        $_POST['notes'],
        $_SESSION['user_id'],
        $_POST['application_id']
    ]);
    
    // If approved, trigger SMS notification
    if ($_POST['decision'] == 'approved') {
        // Include SMS notification functionality
        require_once '../includes/sms_notification.php';
        sendApprovalSMS($_POST['application_id']);
    }
    
    header('Location: pending_approvals.php');
    exit();
}

// Get pending applications
$stmt = $conn->query("
    SELECT 
        a.*,
        u.username as applicant_name,
        u.phone_number,
        j.title as job_title,
        s.username as staff_reviewer
    FROM applications a
    JOIN users u ON a.applicant_id = u.user_id
    JOIN job_posts j ON a.job_id = j.job_id
    LEFT JOIN users s ON a.reviewed_by = s.user_id
    WHERE a.status = 'approved' 
    AND a.head_approval_status IS NULL
    ORDER BY a.created_at DESC
");
$applications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Approvals</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="pending_approvals.php">Pending Approvals</a>
        <a href="approved_applications.php">Approved Applications</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Pending Approvals</h2>
        
        <div class="applications-list">
            <?php foreach ($applications as $app): ?>
                <div class="approval-card">
                    <div class="approval-header">
                        <h3><?php echo htmlspecialchars($app['job_title']); ?></h3>
                        <span class="applicant-info">
                            Applicant: <?php echo htmlspecialchars($app['applicant_name']); ?>
                        </span>
                    </div>
                    
                    <div class="approval-details">
                        <p>Reviewed by: <?php echo htmlspecialchars($app['staff_reviewer']); ?></p>
                        <p>Staff Notes: <?php echo htmlspecialchars($app['staff_notes']); ?></p>
                    </div>
                    
                    <form method="POST" class="approval-form">
                        <input type="hidden" name="application_id" value="<?php echo $app['application_id']; ?>">
                        
                        <div class="form-group">
                            <label>Decision:</label>
                            <select name="decision" required>
                                <option value="">Select Decision</option>
                                <option value="approved">Approve</option>
                                <option value="rejected">Reject</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Notes:</label>
                            <textarea name="notes" rows="3" placeholder="Enter any notes..."></textarea>
                        </div>
                        
                        <div class="button-group">
                            <button type="submit" class="btn-submit">Submit Decision</button>
                            <a href="view_application.php?id=<?php echo $app['application_id']; ?>" class="btn-view">
                                View Full Application
                            </a>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html> 