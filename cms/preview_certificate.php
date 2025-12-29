<?php
session_start();
require_once 'config/database.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validate input parameters
if (!isset($_GET['member_id']) || !is_numeric($_GET['member_id'])) {
    die("Invalid member ID");
}

// Collect all parameters with validation
$data = [
    'member_id' => intval($_GET['member_id']),
    'type' => isset($_GET['type']) ? $_GET['type'] : 'baptism',
    'date_issued' => isset($_GET['date_issued']) ? $_GET['date_issued'] : date('Y-m-d'),
    'location' => isset($_GET['location']) ? $_GET['location'] : '',
    'officiating_clergy' => isset($_GET['officiating_clergy']) ? $_GET['officiating_clergy'] : '',
    'witnesses' => isset($_GET['witnesses']) ? $_GET['witnesses'] : '',
    'godparents' => isset($_GET['godparents']) ? $_GET['godparents'] : ''
];

// Debug output
echo "Received Data:<br>";
print_r($data);
echo "<br><br>";

// Verify member exists before generating certificate
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$data['member_id']]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    die("Member not found - ID: " . $data['member_id']);
}

echo "Member found:<br>";
print_r($member);
echo "<br><br>";

try {
    // Generate temporary preview
    require_once 'includes/certificate_generator.php';
    
    // Check if required directories exist
    $output_dir = __DIR__ . "/generated_certificates/";
    if (!file_exists($output_dir)) {
        if (!mkdir($output_dir, 0777, true)) {
            die("Failed to create output directory: " . $output_dir);
        }
    }
    
    // Check directory permissions
    if (!is_writable($output_dir)) {
        die("Output directory is not writable: " . $output_dir);
    }
    
    echo "Output directory OK: " . $output_dir . "<br><br>";
    
    $temp_file = generateCertificate($data['type'], $data);
    
    echo "Generated file path: " . $temp_file . "<br><br>";

    // Output PDF
    if (file_exists($temp_file)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="certificate_preview.pdf"');
        readfile($temp_file);
        // Optionally delete the temporary file
        // unlink($temp_file);
    } else {
        die("Generated file does not exist: " . $temp_file);
    }
} catch (Exception $e) {
    die("Error generating certificate: " . $e->getMessage() . "<br>Stack trace:<br>" . $e->getTraceAsString());
}