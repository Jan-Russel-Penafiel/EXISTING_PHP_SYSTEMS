<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: members.php");
    exit();
}

$member_id = $_GET['id'];

// Fetch member details
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch();

if (!$member) {
    header("Location: members.php");
    exit();
}

// Fetch certificates for this member
$stmt = $conn->prepare("SELECT * FROM certificates WHERE member_id = ?");
$stmt->execute([$member_id]);
$certificates = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Member - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Member Details</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Full Name:</div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Date of Birth:</div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($member['date_of_birth']); ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Contact Number:</div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($member['contact_number']); ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Email:</div>
                            <div class="col-md-8">
                                <?php echo htmlspecialchars($member['email']); ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Address:</div>
                            <div class="col-md-8">
                                <?php echo nl2br(htmlspecialchars($member['address'])); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificates Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Certificates</h3>
                    </div>
                    <div class="card-body">
                        <?php if (count($certificates) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Date Issued</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($certificates as $cert): ?>
                                        <tr>
                                            <td><?php echo ucfirst(htmlspecialchars($cert['certificate_type'])); ?></td>
                                            <td><?php echo htmlspecialchars($cert['date_issued']); ?></td>
                                            <td>
                                                <a href="view_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                   class="btn btn-info btn-sm">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No certificates found for this member.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="d-grid gap-2">
                    <a href="edit_member.php?id=<?php echo $member['id']; ?>" class="btn btn-warning">Edit Member</a>
                    <a href="issue_certificate.php?member_id=<?php echo $member['id']; ?>" class="btn btn-success">Issue Certificate</a>
                    <a href="members.php" class="btn btn-secondary">Back to Members</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 