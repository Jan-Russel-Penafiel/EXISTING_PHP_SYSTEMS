<?php
session_start();
require_once '../config/database.php';

// Check if the applicant is logged in and has the correct role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit();
}

// Get the application ID from the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to the applications page if no valid ID is provided
    header('Location: my_applications.php');
    exit();
}

$application_id = $_GET['id'];

// Get the application details from the database
$stmt = $conn->prepare("
    SELECT ja.*, jp.title AS job_title, jp.description AS job_description
    FROM job_applications ja
    JOIN job_posts jp ON ja.job_id = jp.job_id
    WHERE ja.application_id = :application_id AND ja.user_id = :user_id
");
$stmt->bindParam(':application_id', $application_id, PDO::PARAM_INT);
$stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$application = $stmt->fetch();

if (!$application) {
    // Redirect to the applications page if no application found for the current user
    header('Location: my_applications.php');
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
        <h2>Application Details</h2>

        <div class="application-detail">
            <div class="application-header">
                <h3><?php echo htmlspecialchars($application['job_title']); ?></h3>
                <span class="status-badge <?php echo strtolower($application['status']); ?>">
                    <?php echo ucfirst($application['status']); ?>
                </span>
            </div>

            <div class="application-details">
                <p><strong>Applied On:</strong> <?php echo date('F j, Y', strtotime($application['created_at'])); ?></p>
                <p><strong>Job Description:</strong> <?php echo nl2br(htmlspecialchars($application['job_description'])); ?></p>
                
                <?php if ($application['resume_path']): ?>
                    <p><strong>Resume:</strong> <a href="../uploads/<?php echo basename($application['resume_path']); ?>" target="_blank">View Resume</a></p>
                <?php else: ?>
                    <p><strong>Resume:</strong> Not available</p>
                <?php endif; ?>
            </div>

            <?php if ($application['status'] === 'pending'): ?>
                <div class="application-actions">
                    <form action="withdraw_application.php" method="POST" 
                          onsubmit="return confirm('Are you sure you want to withdraw this application?');">
                        <input type="hidden" name="application_id" value="<?php echo $application['application_id']; ?>">
                        <button type="submit" class="btn-danger">Withdraw Application</button>
                    </form>
                </div>
            <?php endif; ?>

            <a href="my_applications.php" class="btn-primary">Back to My Applications</a>
        </div>
    </div>
</body>
</html>
