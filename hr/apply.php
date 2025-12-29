<?php
require_once 'db.php';

// Rate limiting
$time_window = 3600; // 1 hour
$max_attempts = 10; // Maximum applications per hour

if (!isset($_SESSION['application_attempts'])) {
    $_SESSION['application_attempts'] = [];
}

// Clean old attempts
$_SESSION['application_attempts'] = array_filter(
    $_SESSION['application_attempts'],
    function($timestamp) use ($time_window) {
        return $timestamp > (time() - $time_window);
    }
);

if (count($_SESSION['application_attempts']) >= $max_attempts) {
    die('Too many applications. Please try again later.');
}

// Add attempt when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['application_attempts'][] = time();
}

// Update session configuration for better security
([
    'cookie_httponly' => true,
    'cookie_secure' => true,
    'cookie_samesite' => 'Strict',
    'gc_maxlifetime' => 3600,
    'use_strict_mode' => 1
]);

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get job details
$job_id = filter_input(INPUT_GET, 'job_id', FILTER_VALIDATE_INT);
$job = null;

if ($job_id) {
    $stmt = $conn->prepare("SELECT * FROM job_postings WHERE id = ? AND status = 'active' AND expiry_date > NOW()");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_application'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }

    // Verify reCAPTCHA
    $recaptcha_secret = "6LfoApUqAAAAAFyuZRuxxBEpYNDITxreocK6Zh4C"; // Move to configuration file
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    if (empty($recaptcha_response)) {
        die('Please complete the reCAPTCHA.');
    }

    $verify_response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
    if ($verify_response === false) {
        die('Failed to verify reCAPTCHA');
    }

    $captcha_success = json_decode($verify_response);
    if (!$captcha_success || !$captcha_success->success) {
        die('reCAPTCHA verification failed');
    }

    // Validate and sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $cover_letter = htmlspecialchars(trim($_POST['cover_letter']));
    
    // Handle resume upload
    $resume = null;
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $max_file_size = 5 * 1024 * 1024; // 5MB limit
        
        if ($_FILES['resume']['size'] > $max_file_size) {
            die('File size too large. Maximum size is 5MB.');
        }
        
        $file_info = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($file_info, $_FILES['resume']['tmp_name']);
        finfo_close($file_info);
        
        if (!in_array($mime_type, $allowed_types)) {
            die('Invalid file type. Please upload PDF or Word documents only.');
        }
        
        $upload_dir = 'uploads/resumes/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $resume = uniqid() . '_' . basename($_FILES['resume']['name']);
        $upload_path = $upload_dir . $resume;
        
        if (!move_uploaded_file($_FILES['resume']['tmp_name'], $upload_path)) {
            die('Failed to upload resume');
        }
        
        // Add additional security for upload path
        $upload_path = realpath($upload_dir) . DIRECTORY_SEPARATOR . $resume;
        if (strpos($upload_path, realpath($upload_dir)) !== 0) {
            die('Invalid upload path');
        }
    }
    
    // Insert application into database
    $stmt = $conn->prepare("INSERT INTO job_applications (job_id, name, email, phone, cover_letter, resume_path, status) 
                           VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isssss", $job_id, $name, $email, $phone, $cover_letter, $resume);
    
    if ($stmt->execute()) {
        // Prepare notification data
        $applicationData = [
            'job_title' => $job['title'],
            'department' => $job['department'],
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'cover_letter' => $cover_letter,
            'resume_path' => $resume
        ];
        
        // Send notification
        require_once 'includes/email_notifications.php';
        sendApplicationNotification($applicationData);
        
        $_SESSION['flash_message'] = "Application submitted successfully!";
        header('Location: apply.php?job_id=' . $job_id . '&success=1');
        exit();
    } else {
        $_SESSION['flash_message'] = "Error submitting application.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        /* Company branding */
        :root {
            --company-primary: #007bff;    /* Replace with your company color */
            --company-secondary: #6c757d;  /* Replace with your secondary color */
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--company-primary) !important;
        }

        .btn-primary {
            background-color: var(--company-primary);
            border-color: var(--company-primary);
        }

        .btn-primary:hover {
            background-color: darken(var(--company-primary), 10%);
            border-color: darken(var(--company-primary), 10%);
        }

        .job-details {
            border-left: 4px solid var(--company-primary);
        }

        /* Add company logo */
        .company-logo {
            max-height: 50px;
            margin-right: 1rem;
        }

        /* Improve form styling */
        .form-control:focus {
            border-color: var(--company-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Add loading indicator for file uploads */
        .upload-progress {
            display: none;
            margin-top: 0.5rem;
        }

        /* Improve mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .job-details {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <?php if ($job): ?>
            <div class="job-details">
                <h2><?php echo htmlspecialchars($job['title']); ?></h2>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($job['department']); ?></p>
                <p><strong>Position:</strong> <?php echo htmlspecialchars($job['position']); ?></p>
                <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                <p><strong>Requirements:</strong><br><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>
            </div>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['flash_message'];
                    unset($_SESSION['flash_message']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Submit Your Application</h3>
                    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label required">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label required">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label required">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   pattern="[0-9+\-\s()]{10,}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cover_letter" class="form-label required">Cover Letter</label>
                            <textarea class="form-control" id="cover_letter" name="cover_letter" rows="5" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="resume" class="form-label required">Resume (PDF or Word)</label>
                            <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                        </div>
                        
                        <div class="mb-3">
                            <div class="g-recaptcha" data-sitekey="6LfoApUqAAAAAFZ8TY4b_oZWU8CSsoEajrKdD5Pl"></div>
                        </div>
                        
                        <button type="submit" name="submit_application" class="btn btn-primary">Submit Application</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                Job posting not found or no longer active.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function validateForm() {
        const fileInput = document.getElementById('resume');
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (fileInput.files[0].size > maxSize) {
            alert('File size too large. Maximum size is 5MB.');
            return false;
        }
        
        if (!grecaptcha.getResponse()) {
            alert('Please complete the reCAPTCHA');
            return false;
        }
        
        return true;
    }
    </script>
</body>
</html> 