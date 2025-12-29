<?php
session_start();
require_once 'config.php';
require_once 'email_functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: ' . ($_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'client_dashboard.php'));
    exit();
}

// Fetch ticket details
$stmt = $conn->prepare("SELECT t.*, u.username, u.email 
                       FROM tickets t 
                       JOIN users u ON t.user_id = u.user_id 
                       WHERE t.ticket_id = ?");
$stmt->execute([$_GET['id']]);
$ticket = $stmt->fetch();

// Fetch responses
$stmt = $conn->prepare("SELECT r.*, u.username 
                       FROM ticket_responses r 
                       JOIN users u ON r.user_id = u.user_id 
                       WHERE r.ticket_id = ? 
                       ORDER BY r.created_at ASC");
$stmt->execute([$_GET['id']]);
$responses = $stmt->fetchAll();

// Handle new response
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['response'])) {
        try {
            $stmt = $conn->prepare("INSERT INTO ticket_responses (ticket_id, user_id, response) 
                                   VALUES (?, ?, ?)");
            $stmt->execute([$_GET['id'], $_SESSION['user_id'], $_POST['response']]);

            // Update ticket status if admin responds
            if ($_SESSION['role'] == 'admin') {
                $stmt = $conn->prepare("UPDATE tickets SET status = 'in_progress' WHERE ticket_id = ?");
                $stmt->execute([$_GET['id']]);
            }

            // Send email notification
            sendTicketUpdate($ticket['email'], [
                'ticket_id' => $ticket['ticket_id'],
                'status' => 'in_progress',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            header("Location: view_ticket.php?id=" . $_GET['id']);
            exit();
        } catch(PDOException $e) {
            $error = "Error adding response: " . $e->getMessage();
        }
    }

    // Handle status update (admin only)
    if (isset($_POST['status']) && $_SESSION['role'] == 'admin') {
        try {
            $stmt = $conn->prepare("UPDATE tickets SET status = ? WHERE ticket_id = ?");
            $stmt->execute([$_POST['status'], $_GET['id']]);

            // Send email notification
            sendTicketUpdate($ticket['email'], [
                'ticket_id' => $ticket['ticket_id'],
                'status' => $_POST['status'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            header("Location: view_ticket.php?id=" . $_GET['id']);
            exit();
        } catch(PDOException $e) {
            $error = "Error updating status: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand">Ticket Details</a>
            <div class="navbar-nav ms-auto">
                <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'client_dashboard.php'; ?>" 
                   class="nav-link">Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Ticket #<?php echo $ticket['ticket_id']; ?></h4>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <form method="POST" class="d-flex align-items-center">
                        <select name="status" class="form-select me-2">
                            <option value="open" <?php echo $ticket['status'] == 'open' ? 'selected' : ''; ?>>Open</option>
                            <option value="in_progress" <?php echo $ticket['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="resolved" <?php echo $ticket['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                            <option value="closed" <?php echo $ticket['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Subject:</strong> <?php echo htmlspecialchars($ticket['subject']); ?>
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> 
                    <span class="badge bg-<?php 
                        echo $ticket['status'] == 'open' ? 'danger' : 
                            ($ticket['status'] == 'in_progress' ? 'warning' : 
                            ($ticket['status'] == 'resolved' ? 'success' : 'secondary')); 
                    ?>">
                        <?php echo ucfirst($ticket['status']); ?>
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Created by:</strong> <?php echo htmlspecialchars($ticket['username']); ?>
                </div>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <div class="card mt-2">
                        <div class="card-body bg-light">
                            <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;"><?php echo htmlspecialchars($ticket['description']); ?></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Responses -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>Responses</h4>
            </div>
            <div class="card-body">
                <?php foreach ($responses as $response): ?>
                    <div class="border-bottom mb-3 pb-3">
                        <div class="d-flex justify-content-between">
                            <strong><?php echo htmlspecialchars($response['username']); ?></strong>
                            <small><?php echo $response['created_at']; ?></small>
                        </div>
                        <p class="mt-2"><?php echo nl2br(htmlspecialchars($response['response'])); ?></p>
                    </div>
                <?php endforeach; ?>

                <!-- Add Response Form -->
                <?php if ($ticket['status'] != 'closed'): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Add Response</label>
                            <textarea name="response" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Response</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info">This ticket is closed. No new responses can be added.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 