<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../login.php');
    exit();
}

$application_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch application and documents
$stmt = $conn->prepare("
    SELECT 
        d.*,
        a.status as application_status,
        u.username as applicant_name,
        j.title as job_title
    FROM application_documents d
    JOIN applications a ON d.application_id = a.application_id
    JOIN users u ON a.applicant_id = u.user_id
    JOIN job_posts j ON a.job_id = j.job_id
    WHERE d.application_id = ?
");
$stmt->execute([$application_id]);
$documents = $stmt->fetchAll();

// Handle document verification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['document_status'] as $doc_id => $status) {
        $stmt = $conn->prepare("
            UPDATE application_documents 
            SET verification_status = ?,
                verification_notes = ?,
                verified_by = ?,
                verified_at = CURRENT_TIMESTAMP
            WHERE document_id = ?
        ");
        $stmt->execute([
            $status,
            $_POST['notes'][$doc_id],
            $_SESSION['user_id'],
            $doc_id
        ]);
    }
    
    header('Location: review_applications.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Documents</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="review_applications.php">Review Applications</a>
        <a href="verify_documents.php">Verify Documents</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Document Verification</h2>
        
        <?php if ($documents): ?>
            <div class="application-info">
                <h3>Application Details</h3>
                <p>Applicant: <?php echo htmlspecialchars($documents[0]['applicant_name']); ?></p>
                <p>Position: <?php echo htmlspecialchars($documents[0]['job_title']); ?></p>
            </div>
            
            <form method="POST" class="verification-form">
                <?php foreach ($documents as $doc): ?>
                    <div class="document-verification-card">
                        <div class="document-info">
                            <h4><?php echo ucfirst($doc['document_type']); ?></h4>
                            <a href="../uploads/<?php echo $doc['file_path']; ?>" target="_blank" class="btn-view">
                                View Document
                            </a>
                        </div>
                        
                        <div class="verification-controls">
                            <div class="form-group">
                                <label>Verification Status:</label>
                                <select name="document_status[<?php echo $doc['document_id']; ?>]" required>
                                    <option value="">Select Status</option>
                                    <option value="verified">Verified</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="pending_clarification">Need Clarification</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Notes:</label>
                                <textarea name="notes[<?php echo $doc['document_id']; ?>]" rows="2"
                                    placeholder="Enter verification notes..."><?php echo htmlspecialchars($doc['verification_notes'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <button type="submit" class="btn-submit">Save Verification Results</button>
            </form>
        <?php else: ?>
            <p>No documents found for verification.</p>
        <?php endif; ?>
    </div>
</body>
</html> 