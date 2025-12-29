<?php
require_once 'db.php';


// Validate and sanitize input
$application_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$application_id) {
    die('Invalid application ID');
}

// Fetch application details with job information
$query = "SELECT ja.*, jp.title as job_title, jp.department, jp.description as job_description, jp.position
          FROM job_applications ja 
          LEFT JOIN job_postings jp ON ja.job_id = jp.id 
          WHERE ja.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $application_id);
$stmt->execute();
$result = $stmt->get_result();
$application = $result->fetch_assoc();

if (!$application) {
    die('Application not found');
}

// Add this near the top of the PHP section, after session_start()
if (!isset($_SESSION['last_submission_time'])) {
    $_SESSION['last_submission_time'] = 0;
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    // Add submission time check
    $current_time = time();
    if ($current_time - $_SESSION['last_submission_time'] < 2) {
        die('Please wait before submitting again');
    }
    
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }
    
    $_SESSION['last_submission_time'] = $current_time;
    
    // Replace FILTER_SANITIZE_STRING with direct validation
    $new_status = trim($_POST['status']);
    $allowed_statuses = ['pending', 'shortlisted', 'approved', 'rejected'];
    
    if (!in_array($new_status, $allowed_statuses)) {
        die('Invalid status value');
    }
    
    $update_stmt = $conn->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_status, $application_id);
    
    if ($update_stmt->execute()) {
        $application['status'] = $new_status;
        
        // Send email notification about status change
        require_once 'includes/email_notifications.php';
        sendStatusUpdateNotification($application);
    }
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h2>Application Details</h2>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <?php echo htmlspecialchars($application['job_title']); ?>
                            <span class="badge bg-<?php echo $application['status'] === 'pending' ? 'warning' : 
                                ($application['status'] === 'approved' ? 'success' : 'danger'); ?>">
                                <?php echo ucfirst(htmlspecialchars($application['status'])); ?>
                            </span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h4>Applicant Information</h4>
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($application['name']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($application['email']); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($application['phone']); ?></p>
                                <p><strong>Applied:</strong> <?php echo date('F j, Y', strtotime($application['created_at'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h4>Job Information</h4>
                                <p><strong>Department:</strong> <?php echo htmlspecialchars($application['department']); ?></p>
                                <p><strong>Position:</strong> <?php echo htmlspecialchars($application['position']); ?></p>
                                <p><strong>Title:</strong> <?php echo htmlspecialchars($application['job_title']); ?></p>
                            </div>
                        </div>

                        <h4>Cover Letter</h4>
                        <div class="cover-letter mb-4">
                            <?php echo nl2br(htmlspecialchars($application['cover_letter'])); ?>
                        </div>

                        <?php if ($application['resume_path']): ?>
                            <div class="mb-4">
                                <a href="download_resume.php?id=<?php echo $application_id; ?>" 
                                   class="btn btn-primary">
                                    Download Resume
                                </a>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="mt-4">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row align-items-end">
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Update Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="pending" <?php echo $application['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="shortlisted" <?php echo $application['status'] === 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>

                                        <option value="approved" <?php echo $application['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="rejected" <?php echo $application['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <a href="applications.php" class="btn btn-secondary">Back to Applications</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Store form's initial values
        const form = document.querySelector('form');
        const initialStatus = form.querySelector('#status').value;
        
        // Prevent form submission if values haven't changed
        form.addEventListener('submit', function(e) {
            const currentStatus = this.querySelector('#status').value;
            
            if (currentStatus === initialStatus) {
                e.preventDefault();
                return;
            }
            
            // Store the current values as initial values after successful submission
            setTimeout(() => {
                initialStatus = currentStatus;
            }, 100);
        });
    </script>
</body>
</html> 