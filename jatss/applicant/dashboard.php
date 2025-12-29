<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit();
}

// Get applicant's applications
$stmt = $conn->prepare("
    SELECT a.*, j.title as job_title, i.schedule_date
    FROM applications a
    JOIN job_posts j ON a.job_id = j.job_id
    LEFT JOIN interviews i ON a.application_id = i.application_id
    WHERE a.applicant_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Applicant Dashboard</title>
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
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_id'] ?? 'Applicant'); ?></h2>
        
        <div class="application-status">
            <h3>Your Recent Applications</h3>
            <?php if ($applications): ?>
                <div class="applications-grid">
                    <?php foreach ($applications as $app): ?>
                        <div class="application-card">
                            <h4><?php echo htmlspecialchars($app['job_title']); ?></h4>
                            <p>Status: <span class="status-<?php echo $app['status']; ?>">
                                <?php echo ucfirst($app['status']); ?>
                            </span></p>
                            <?php if ($app['schedule_date']): ?>
                                <p>Interview: <?php echo date('Y-m-d H:i', strtotime($app['schedule_date'])); ?></p>
                            <?php endif; ?>
                            <a href="application_detail.php?id=<?php echo $app['application_id']; ?>" class="btn-view">
                                View Details
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>You haven't submitted any applications yet.</p>
                <a href="view_jobs.php" class="btn-primary">Browse Available Jobs</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 