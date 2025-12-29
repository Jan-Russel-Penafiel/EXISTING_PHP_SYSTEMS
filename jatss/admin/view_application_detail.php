<?php
session_start();
require_once '../config/database.php';

// Ensure the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Check if an application ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: view_applications.php');
    exit();
}

$application_id = $_GET['id'];

// Get the application details
$stmt = $conn->prepare("
    SELECT ja.*, u.username AS applicant_name, u.email AS applicant_email, jp.title AS job_title, jp.description AS job_description
    FROM job_applications ja
    JOIN users u ON ja.user_id = u.user_id
    JOIN job_posts jp ON ja.job_id = jp.job_id
    WHERE ja.application_id = :application_id
");
$stmt->bindParam(':application_id', $application_id, PDO::PARAM_INT);
$stmt->execute();
$application = $stmt->fetch();

// If the application does not exist, redirect back to the applications list
if (!$application) {
    header('Location: view_applications.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_jobs.php">Manage Jobs</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="view_applications.php">Applications</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Application Details</h2>

        <div class="application-detail">
            <p><strong>Applicant Name:</strong> <?php echo htmlspecialchars($application['applicant_name']); ?></p>
            <p><strong>Applicant Email:</strong> <?php echo htmlspecialchars($application['applicant_email']); ?></p>
            <p><strong>Job Position:</strong> <?php echo htmlspecialchars($application['job_title']); ?></p>
            <p><strong>Job Description:</strong> <?php echo nl2br(htmlspecialchars($application['job_description'])); ?></p>
            <p><strong>Application Status:</strong> <?php echo ucfirst($application['status']); ?></p>
            <p><strong>Applied On:</strong> <?php echo date('F j, Y', strtotime($application['created_at'])); ?></p>

            <?php if ($application['resume_path']): ?>
                <p><strong>Resume:</strong> <a href="../uploads/<?php echo basename($application['resume_path']); ?>" target="_blank">View Resume</a></p>
            <?php endif; ?>
        </div>

        <!-- Status Update Section (Admin can change the status) -->
        <div class="application-status-update">
            <form action="change_application_status.php" method="POST" onsubmit="return confirm('Are you sure you want to update the status of this application?');">
                <input type="hidden" name="application_id" value="<?php echo $application['application_id']; ?>">
                <label for="new_status"><strong>Update Status:</strong></label>
                <select name="new_status" id="new_status">
                    <option value="pending" <?php echo $application['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="under_review" <?php echo $application['status'] === 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                    <option value="approved" <?php echo $application['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo $application['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
                <button type="submit" class="btn-primary">Update Status</button>
            </form>
        </div>

        <div class="application-actions">
            <a href="view_applications.php" class="btn-back">Back to Applications</a>
        </div>
    </div>
</body>
</html>
