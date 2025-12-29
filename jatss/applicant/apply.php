<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit();
}

// Check if the job ID is provided in the URL
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    header('Location: view_jobs.php');
    exit();
}

$job_id = $_GET['job_id'];

// Get job details from the database
$stmt = $conn->prepare("SELECT * FROM job_posts WHERE job_id = :job_id AND status = 'open'");
$stmt->bindParam(':job_id', $job_id, PDO::PARAM_INT);
$stmt->execute();
$job = $stmt->fetch();

if (!$job) {
    header('Location: view_jobs.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if a file was uploaded
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $resume = $_FILES['resume'];
        $resumeName = $resume['name'];
        $resumeTmpName = $resume['tmp_name'];
        $resumeSize = $resume['size'];
        $resumeError = $resume['error'];

        // Validate file size and type (e.g., limit to 2MB and only PDF or DOCX)
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

        if ($resumeSize > $maxSize) {
            $errorMessage = "Resume is too large. Maximum size is 2MB.";
        } elseif (!in_array($resume['type'], $allowedTypes)) {
            $errorMessage = "Invalid file type. Only PDF and DOCX are allowed.";
        } else {
            // Move the file to a secure directory
            $resumePath = '../uploads/' . uniqid('resume_') . '_' . basename($resumeName);
            if (move_uploaded_file($resumeTmpName, $resumePath)) {
                // Insert application record into the database
                $stmt = $conn->prepare("INSERT INTO job_applications (user_id, job_id, resume_path, status) VALUES (:user_id, :job_id, :resume_path, 'pending')");
                $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
                $stmt->bindParam(':job_id', $job_id, PDO::PARAM_INT);
                $stmt->bindParam(':resume_path', $resumePath, PDO::PARAM_STR);

                if ($stmt->execute()) {
                    $successMessage = "Your application has been submitted successfully!";
                } else {
                    $errorMessage = "There was an error submitting your application. Please try again.";
                }
            } else {
                $errorMessage = "Error uploading the resume. Please try again.";
            }
        }
    } else {
        $errorMessage = "Please upload a resume.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Job - <?php echo htmlspecialchars($job['title']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="view_jobs.php">View Jobs</a>
        <a href="my_applications.php">My Applications</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="apply-form">
        <h2>Apply for <?php echo htmlspecialchars($job['title']); ?></h2>
        
        <?php if (isset($successMessage)): ?>
            <div class="success-message"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
            <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        
        <form action="apply.php?job_id=<?php echo $job_id; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="resume">Upload Resume (PDF/DOCX, max 2MB):</label>
                <input type="file" name="resume" id="resume" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn-submit">Submit Application</button>
            </div>
        </form>
        
        <a href="view_jobs.php" class="btn-back">Back to Job Listings</a>
    </div>
</body>
</html>
