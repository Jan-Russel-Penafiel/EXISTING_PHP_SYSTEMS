<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    
    // Start transaction
    $conn->beginTransaction();
    
    try {
        // Insert ticket
        $stmt = $conn->prepare("INSERT INTO tickets (user_id, subject, description, priority, status) 
                               VALUES (?, ?, ?, ?, 'open')");
        $stmt->execute([$_SESSION['user_id'], $subject, $description, $priority]);
        $ticket_id = $conn->lastInsertId();
        
        // Handle file uploads
        if (!empty($_FILES['attachments']['name'][0])) {
            $upload_dir = 'uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['attachments']['name'][$key];
                $file_size = $_FILES['attachments']['size'][$key];
                $file_tmp = $_FILES['attachments']['tmp_name'][$key];
                $file_type = $_FILES['attachments']['type'][$key];
                
                // Generate unique filename
                $file_path = $upload_dir . uniqid() . '_' . $file_name;
                
                // Check file size (limit to 5MB)
                if ($file_size > 5242880) {
                    throw new Exception("File size must be less than 5MB");
                }
                
                // Check file type (allow only certain file types)
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword'];
                if (!in_array($file_type, $allowed_types)) {
                    throw new Exception("Invalid file type");
                }
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $file_path)) {
                    $stmt = $conn->prepare("INSERT INTO attachments (ticket_id, file_name, file_path) 
                                         VALUES (?, ?, ?)");
                    $stmt->execute([$ticket_id, $file_name, $file_path]);
                } else {
                    throw new Exception("Failed to upload file");
                }
            }
        }
        
        $conn->commit();
        header('Location: dashboard.php');
        exit;
        
    } catch (Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Create New Ticket</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Subject</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Priority</label>
                                <select name="priority" class="form-control" required>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Attachments</label>
                                <input type="file" name="attachments[]" class="form-control" multiple>
                                <small class="text-muted">
                                    Allowed files: JPG, PNG, GIF, PDF, DOC (Max size: 5MB each)
                                </small>
                            </div>
                            <button type="submit" class="btn btn-primary">Create Ticket</button>
                            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
