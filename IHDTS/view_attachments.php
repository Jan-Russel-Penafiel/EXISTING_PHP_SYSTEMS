<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['ticket_id'])) {
    header('Location: dashboard.php');
    exit;
}

$ticket_id = $_GET['ticket_id'];

// Fetch attachments
$stmt = $conn->prepare("SELECT * FROM attachments WHERE ticket_id = ?");
$stmt->execute([$ticket_id]);
$attachments = $stmt->fetchAll();

// Fetch ticket details
$stmt = $conn->prepare("SELECT * FROM tickets WHERE ticket_id = ?");
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch();

// Check if user has access to this ticket
if ($_SESSION['role'] !== 'admin' && $ticket['user_id'] !== $_SESSION['user_id']) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attachments - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Attachments for Ticket #<?php echo $ticket_id; ?></h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($attachments)): ?>
                            <p>No attachments found for this ticket.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($attachments as $attachment): ?>
                                    <a href="<?php echo $attachment['file_path']; ?>" 
                                       class="list-group-item list-group-item-action"
                                       target="_blank">
                                        <?php echo $attachment['file_name']; ?>
                                        <small class="text-muted float-end">
                                            <?php echo $attachment['uploaded_at']; ?>
                                        </small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <a href="view_ticket.php?id=<?php echo $ticket_id; ?>" 
                               class="btn btn-secondary">Back to Ticket</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
