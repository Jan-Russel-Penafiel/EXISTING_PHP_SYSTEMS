<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: certificates.php");
    exit();
}

$cert_id = $_GET['id'];

// Fetch certificate details
$stmt = $conn->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->execute([$cert_id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    header("Location: certificates.php");
    exit();
}

// Fetch all members for dropdown
$stmt = $conn->query("SELECT id, first_name, last_name FROM members ORDER BY first_name");
$members = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $certificate_type = $_POST['certificate_type'];
    $date_issued = $_POST['date_issued'];
    $location = $_POST['location'];
    $officiating_clergy = $_POST['officiating_clergy'];
    $witnesses = $_POST['witnesses'];
    $godparents = $_POST['godparents'];

    // Handle file upload if new file is selected
    $certificate_file = $certificate['certificate_file'];
    if (isset($_FILES['certificate_file']) && $_FILES['certificate_file']['error'] == 0) {
        $target_dir = "uploads/certificates/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $certificate_file = $target_dir . time() . '_' . basename($_FILES['certificate_file']['name']);
        move_uploaded_file($_FILES['certificate_file']['tmp_name'], $certificate_file);
    }

    $stmt = $conn->prepare("UPDATE certificates SET 
        member_id = ?, 
        certificate_type = ?, 
        date_issued = ?, 
        location = ?, 
        officiating_clergy = ?, 
        certificate_file = ?,
        witnesses = ?,
        godparents = ?
        WHERE id = ?");
    
    try {
        $stmt->execute([$member_id, $certificate_type, $date_issued, $location, 
            $officiating_clergy, $certificate_file, $witnesses, $godparents, $cert_id]);
        $_SESSION['success'] = "Certificate updated successfully!";
        header("Location: certificates.php");
        exit();
    } catch(PDOException $e) {
        $error = "Failed to update certificate. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Certificate - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Edit Certificate</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="member_id" class="form-label">Member</label>
                                <select class="form-select" id="member_id" name="member_id" required>
                                    <?php foreach ($members as $member): ?>
                                        <option value="<?php echo $member['id']; ?>" 
                                            <?php echo ($member['id'] == $certificate['member_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="certificate_type" class="form-label">Certificate Type</label>
                                <select class="form-select" id="certificate_type" name="certificate_type" required>
                                    <?php 
                                    $types = ['baptism', 'marriage', 'confirmation', 'communion'];
                                    foreach ($types as $type): 
                                    ?>
                                        <option value="<?php echo $type; ?>" 
                                            <?php echo ($type == $certificate['certificate_type']) ? 'selected' : ''; ?>>
                                            <?php echo ucfirst($type); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date_issued" class="form-label">Date Issued</label>
                                <input type="date" class="form-control" id="date_issued" name="date_issued" 
                                    value="<?php echo $certificate['date_issued']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                    value="<?php echo htmlspecialchars($certificate['location']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="officiating_clergy" class="form-label">Officiating Clergy</label>
                                <input type="text" class="form-control" id="officiating_clergy" name="officiating_clergy" 
                                    value="<?php echo htmlspecialchars($certificate['officiating_clergy']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="witnesses" class="form-label">Witnesses</label>
                                <textarea class="form-control" id="witnesses" name="witnesses" rows="2"><?php echo htmlspecialchars($certificate['witnesses']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="godparents" class="form-label">Godparents</label>
                                <textarea class="form-control" id="godparents" name="godparents" rows="2"><?php echo htmlspecialchars($certificate['godparents']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="certificate_file" class="form-label">Upload New Certificate (optional)</label>
                                <input type="file" class="form-control" id="certificate_file" name="certificate_file">
                                <?php if ($certificate['certificate_file']): ?>
                                    <small class="text-muted">Current file: <?php echo basename($certificate['certificate_file']); ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Update Certificate</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 