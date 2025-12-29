<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$ticket_id = $_GET['id'];

// Fetch ticket details
$stmt = $conn->prepare("SELECT t.*, u.username FROM tickets t 
                       JOIN users u ON t.user_id = u.id 
                       WHERE t.ticket_id = ?");
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch();

// Fetch comments
$stmt = $conn->prepare("SELECT c.*, u.username FROM comments c 
                       JOIN users u ON c.user_id = u.id 
                       WHERE c.ticket_id = ? 
                       ORDER BY c.created_at DESC");
$stmt->execute([$ticket_id]);
$comments = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE tickets SET status = ? WHERE ticket_id = ?");
    $stmt->execute([$new_status, $ticket_id]);
    header("Location: view_ticket.php?id=$ticket_id");
    exit;
}

// Handle new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO comments (ticket_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->execute([$ticket_id, $_SESSION['user_id'], $comment]);
    header("Location: view_ticket.php?id=$ticket_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Ticket - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Ticket Details -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Ticket #<?php echo $ticket['ticket_id']; ?></h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $ticket['subject']; ?></h5>
                        <p class="card-text"><?php echo nl2br($ticket['description']); ?></p>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Created by:</strong> <?php echo $ticket['username']; ?></p>
                                <p><strong>Created at:</strong> <?php echo $ticket['created_at']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p>
                                    <strong>Status:</strong> 
                                    <span class="badge bg-<?php 
                                        echo $ticket['status'] === 'open' ? 'warning' : 
                                            ($ticket['status'] === 'in_progress' ? 'info' : 'success'); 
                                    ?>">
                                        <?php echo ucfirst($ticket['status']); ?>
                                    </span>
                                </p>
                                <p>
                                    <strong>Priority:</strong> 
                                    <span class="badge bg-<?php 
                                        echo $ticket['priority'] === 'high' ? 'danger' : 
                                            ($ticket['priority'] === 'medium' ? 'warning' : 'success'); 
                                    ?>">
                                        <?php echo ucfirst($ticket['priority']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <!-- Status Update Form -->
                        <form method="POST" class="mt-3">
                            <div class="input-group">
                                <select name="status" class="form-select">
                                    <option value="open" <?php echo $ticket['status'] === 'open' ? 'selected' : ''; ?>>Open</option>
                                    <option value="in_progress" <?php echo $ticket['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="closed" <?php echo $ticket['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="card">
                    <div class="card-header">
                        <h4>Comments</h4>
                    </div>
                    <div class="card-body">
                        <!-- Add Comment Form -->
                        <form method="POST" class="mb-4">
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" name="add_comment" class="btn btn-primary">Add Comment</button>
                        </form>

                        <!-- Comments List -->
                        <?php foreach ($comments as $comment): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <p class="card-text"><?php echo nl2br($comment['comment']); ?></p>
                                <div class="text-muted">
                                    <small>
                                        By <?php echo $comment['username']; ?> 
                                        on <?php echo $comment['created_at']; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Attachments Sidebar -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Attachments</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM attachments WHERE ticket_id = ?");
                        $stmt->execute([$ticket_id]);
                        $attachments = $stmt->fetchAll();
                        
                        if (empty($attachments)): ?>
                            <p>No attachments found.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($attachments as $attachment): ?>
                                    <a href="<?php echo $attachment['file_path']; ?>" 
                                       class="list-group-item list-group-item-action"
                                       target="_blank">
                                        <?php echo $attachment['file_name']; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
