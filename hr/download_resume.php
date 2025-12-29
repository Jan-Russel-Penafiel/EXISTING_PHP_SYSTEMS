<?php
require_once 'db.php';


// Validate and sanitize input
$application_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$application_id) {
    die('Invalid application ID');
}

// Fetch resume information
$stmt = $conn->prepare("SELECT resume_path, name FROM job_applications WHERE id = ?");
$stmt->bind_param("i", $application_id);
$stmt->execute();
$result = $stmt->get_result();
$application = $result->fetch_assoc();

if (!$application || !$application['resume_path']) {
    die('Resume not found');
}

$resume_path = 'uploads/resumes/' . $application['resume_path'];

// Security checks
if (!file_exists($resume_path)) {
    die('Resume file not found');
}

// Validate file path to prevent directory traversal
$real_path = realpath($resume_path);
$uploads_dir = realpath('uploads/resumes');
if (strpos($real_path, $uploads_dir) !== 0) {
    die('Invalid file path');
}

// Get file information
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $resume_path);
finfo_close($finfo);

// Validate mime type
$allowed_types = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

if (!in_array($mime_type, $allowed_types)) {
    die('Invalid file type');
}

// Set headers for download
header('Content-Type: ' . $mime_type);
header('Content-Disposition: attachment; filename="' . basename($application['resume_path']) . '"');
header('Content-Length: ' . filesize($resume_path));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Output file
readfile($resume_path);
exit();
?> 