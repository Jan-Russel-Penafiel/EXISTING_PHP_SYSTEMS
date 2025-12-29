<?php
session_start();
require_once '../config/database.php';

// Ensure the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get all applications with related job and applicant details
$stmt = $conn->query("
    SELECT ja.*, u.username AS applicant_name, jp.title AS job_title, jp.description AS job_description
    FROM job_applications ja
    JOIN users u ON ja.user_id = u.user_id
    JOIN job_posts jp ON ja.job_id = jp.job_id
    ORDER BY ja.created_at DESC
");
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Applications</title>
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
        <h2>Applications Overview</h2>
        
        <!-- Filter Options -->
        <div class="filter-section">
            <form method="GET">
                <select name="status">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="under_review" <?php echo $statusFilter === 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                    <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
                <button type="submit">Filter</button>
            </form>
        </div>
        
        <!-- Applications List -->
        <div class="applications-list">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Job Position</th>
                        <th>Status</th>
                        <th>Applied Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($applications): ?>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['applicant_name']); ?></td>
                                <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                                <td><?php echo htmlspecialchars($app['status']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($app['created_at'])); ?></td>
                                <td>
                                    <a href="view_application_detail.php?id=<?php echo $app['application_id']; ?>" class="btn-view">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No applications found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
