<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle job post creation/editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'create') {
            $stmt = $conn->prepare("
                INSERT INTO job_posts (title, description, requirements, status, schedule_date, schedule_time) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_POST['title'], 
                $_POST['description'], 
                $_POST['requirements'], 
                $_POST['status'], 
                $_POST['schedule_date'], 
                $_POST['schedule_time']
            ]);
        } elseif ($_POST['action'] == 'edit') {
            $stmt = $conn->prepare("
                UPDATE job_posts 
                SET title = ?, description = ?, requirements = ?, status = ?, schedule_date = ?, schedule_time = ? 
                WHERE job_id = ?
            ");
            $stmt->execute([
                $_POST['title'], 
                $_POST['description'], 
                $_POST['requirements'], 
                $_POST['status'], 
                $_POST['schedule_date'], 
                $_POST['schedule_time'], 
                $_POST['job_id']
            ]);
        }
    }
}

// Get all jobs
$jobs = $conn->query("SELECT * FROM job_posts ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <!-- Same navigation as dashboard -->
    </div>
    
    <div class="dashboard">
        <h2>Manage Job Postings</h2>
        
        <!-- Add New Job Form -->
        <div class="job-form">
            <h3>Add New Job</h3>
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Requirements:</label>
                    <textarea name="requirements" required></textarea>
                </div>
                <div class="form-group">
                    <label>Status:</label>
                    <select name="status">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Schedule Date:</label>
                    <input type="date" name="schedule_date" required>
                </div>
                <div class="form-group">
                    <label>Schedule Time:</label>
                    <input type="time" name="schedule_time" required>
                </div>
                <button type="submit">Create Job</button>
            </form>
        </div>
        
        <!-- List of Jobs -->
        <div class="jobs-list">
            <h3>Current Job Postings</h3>
            <?php foreach ($jobs as $job): ?>
                <div class="job-item">
                    <h4><?php echo htmlspecialchars($job['title']); ?></h4>
                    <p><?php echo htmlspecialchars($job['description']); ?></p>
                    <p><strong>Scheduled for:</strong> 
                        <?php echo htmlspecialchars($job['schedule_date']); ?> 
                        at 
                        <?php echo htmlspecialchars($job['schedule_time']); ?>
                    </p>
                    <div class="job-actions">
                        <button onclick="editJob(<?php echo $job['job_id']; ?>)">Edit</button>
                        <button onclick="deleteJob(<?php echo $job['job_id']; ?>)">Delete</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
