<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: certificates.php");
    exit();
}

$cert_id = $_GET['id'];

// First get the certificate file path
$stmt = $conn->prepare("SELECT certificate_file FROM certificates WHERE id = ?");
$stmt->execute([$cert_id]);
$certificate = $stmt->fetch();

// Delete the physical file if it exists
if ($certificate && $certificate['certificate_file'] && file_exists($certificate['certificate_file'])) {
    unlink($certificate['certificate_file']);
}

// Delete the certificate record
$stmt = $conn->prepare("DELETE FROM certificates WHERE id = ?");
try {
    $stmt->execute([$cert_id]);
    $_SESSION['success'] = "Certificate deleted successfully!";
} catch(PDOException $e) {
    $_SESSION['error'] = "Failed to delete certificate. Please try again.";
}

header("Location: certificates.php");
exit();
?> 