<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit();
}

// Get all applications for the current applicant
$stmt = $conn->prepare("
    SELECT ja.*, jp.title AS job_title, jp.description AS job_description
    FROM job_applications ja
    JOIN job_posts jp ON ja.job_id = jp.job_id
    WHERE ja.user_id = :user_id
    ORDER BY ja.created_at DESC
");
$stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$applications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .status-badge {
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}

.status-badge.pending {
    background-color: #f0ad4e;
    color: white;
}

.status-badge.under_review {
    background-color: #5bc0de;
    color: white;
}

.status-badge.approved {
    background-color: #5cb85c;
    color: white;
}

.status-badge.rejected {
    background-color: #d9534f;
    color: white;
}

    </style>
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="view_jobs.php">View Jobs</a>
        <a href="my_applications.php">My Applications</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>My Applications</h2>

        <?php if ($applications): ?>
            <div class="applications-list">
                <?php foreach ($applications as $app): ?>
                    <div class="application-item">
                        <div class="application-header">
                            <h3><?php echo htmlspecialchars($app['job_title']); ?></h3>
                           
                        </div>
                        
                        <div class="application-details">
                            <p><strong>Applied On:</strong> <?php echo date('F j, Y', strtotime($app['created_at'])); ?></p>
                            <p><strong>Job Description:</strong> <?php echo htmlspecialchars($app['job_description']); ?></p>
                            
                            <!-- Display Resume if available -->
                            <?php if ($app['resume_path']): ?>
                                <p><strong>Resume:</strong> <a href="../uploads/<?php echo basename($app['resume_path']); ?>" target="_blank">View Resume</a></p>
                            <?php endif; ?>
                        </div>

                        <div class="application-actions">
                            <a href="application_detail.php?id=<?php echo $app['application_id']; ?>" class="btn-view">View Details</a>

                            <?php if ($app['status'] === 'pending'): ?>
                                <form action="withdraw_application.php" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to withdraw this application?');">
                                    <input type="hidden" name="application_id" value="<?php echo $app['application_id']; ?>">
                                    <button type="submit" class="btn-danger">Withdraw Application</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-applications">
                <p>You haven't submitted any applications yet.</p>
                <a href="view_jobs.php" class="btn-primary">Browse Available Jobs</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
