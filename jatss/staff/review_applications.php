<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../login.php');
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'pending';

// Get applications based on status
$stmt = $conn->prepare("
    SELECT 
        a.*,
        u.username as applicant_name,
        j.title as job_title
    FROM applications a
    JOIN users u ON a.applicant_id = u.user_id
    JOIN job_posts j ON a.job_id = j.job_id
    WHERE a.status = ?
    ORDER BY a.created_at DESC
");
$stmt->execute([$status_filter]);
$applications = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['application_id'])) {
    $stmt = $conn->prepare("
        UPDATE applications 
        SET status = ?, staff_notes = ?
        WHERE application_id = ?
    ");
    $stmt->execute([
        $_POST['new_status'],
        $_POST['staff_notes'],
        $_POST['application_id']
    ]);
    
    header('Location: review_applications.php?status=' . $status_filter);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review Applications</title>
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
        <h2>Review Applications</h2>
        
        <div class="status-tabs">
            <a href="?status=pending" class="tab <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">
                Pending
            </a>
            <a href="?status=under_review" class="tab <?php echo $status_filter == 'under_review' ? 'active' : ''; ?>">
                Under Review
            </a>
        </div>
        
        <div class="applications-list">
            <?php foreach ($applications as $app): ?>
                <div class="application-review-card">
                    <div class="application-header">
                        <h3><?php echo htmlspecialchars($app['job_title']); ?></h3>
                        <span class="applicant-name">
                            Applicant: <?php echo htmlspecialchars($app['applicant_name']); ?>
                        </span>
                    </div>
                    
                    <div class="application-actions">
                        <form method="POST" class="review-form">
                            <input type="hidden" name="application_id" value="<?php echo $app['application_id']; ?>">
                            
                            <div class="form-group">
                                <label>Update Status:</label>
                                <select name="new_status" required>
                                    <option value="under_review">Mark Under Review</option>
                                    <option value="pending">Return to Pending</option>
                                    <option value="approved">Forward for Approval</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Staff Notes:</label>
                                <textarea name="staff_notes" rows="3"><?php echo htmlspecialchars($app['staff_notes'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="button-group">
                                <button type="submit" class="btn-submit">Update Status</button>
                                <a href="view_documents.php?id=<?php echo $app['application_id']; ?>" class="btn-view">
                                    View Documents
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html> 