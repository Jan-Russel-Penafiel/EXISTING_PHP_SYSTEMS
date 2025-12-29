<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit();
}

// Get all open jobs
$stmt = $conn->query("SELECT * FROM job_posts WHERE status = 'open' ORDER BY created_at DESC");
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Jobs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="view_jobs.php">View Jobs</a>
        <a href="my_applications.php">My Applications</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Available Job Positions</h2>
        
        <div class="jobs-grid">
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <div class="job-description">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                    <div class="job-requirements">
                        <h4>Requirements:</h4>
                        <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
                    </div>
                    <div class="job-schedule">
                        <h4>Scheduled:</h4>
                        <p>
                            Date: <?php echo htmlspecialchars($job['schedule_date']); ?><br>
                            Time: <?php echo htmlspecialchars($job['schedule_time']); ?>
                        </p>
                    </div>
                    <div class="job-actions">
                        <a href="apply.php?job_id=<?php echo $job['job_id']; ?>" class="btn-apply">
                            Apply Now
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
