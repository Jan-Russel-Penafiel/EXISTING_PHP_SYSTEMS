<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle search and filters
$where_conditions = [];
$params = [];

// Search functionality
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $where_conditions[] = "(t.subject LIKE ? OR t.description LIKE ?)";
    $search_term = "%" . $_GET['search'] . "%";
    $params[] = $search_term;
    $params[] = $search_term;
}

// Status filter
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where_conditions[] = "t.status = ?";
    $params[] = $_GET['status'];
}

// Priority filter
if (isset($_GET['priority']) && !empty($_GET['priority'])) {
    $where_conditions[] = "t.priority = ?";
    $params[] = $_GET['priority'];
}

// Date range filter
if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
    $where_conditions[] = "t.created_at >= ?";
    $params[] = $_GET['date_from'] . " 00:00:00";
}
if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
    $where_conditions[] = "t.created_at <= ?";
    $params[] = $_GET['date_to'] . " 23:59:59";
}

// Build the query
$query = "SELECT t.*, u.username FROM tickets t 
          JOIN users u ON t.user_id = u.id";
if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

// Sorting
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$allowed_columns = ['ticket_id', 'subject', 'status', 'priority', 'created_at'];
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'created_at';
}
$query .= " ORDER BY t.$sort_column $sort_order";

// Execute query
$stmt = $conn->prepare($query);
$stmt->execute($params);
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Help Desk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Help Desk System</a>
            <div class="navbar-nav ms-auto">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link" href="admin_panel.php">Admin Panel</a>
                <?php endif; ?>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Search and Filter Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search tickets..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="open" <?php echo isset($_GET['status']) && $_GET['status'] === 'open' ? 'selected' : ''; ?>>Open</option>
                            <option value="in_progress" <?php echo isset($_GET['status']) && $_GET['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="closed" <?php echo isset($_GET['status']) && $_GET['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="priority" class="form-control">
                            <option value="">All Priority</option>
                            <option value="low" <?php echo isset($_GET['priority']) && $_GET['priority'] === 'low' ? 'selected' : ''; ?>>Low</option>
                            <option value="medium" <?php echo isset($_GET['priority']) && $_GET['priority'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                            <option value="high" <?php echo isset($_GET['priority']) && $_GET['priority'] === 'high' ? 'selected' : ''; ?>>High</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_from" class="form-control" 
                               value="<?php echo isset($_GET['date_from']) ? $_GET['date_from'] : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_to" class="form-control" 
                               value="<?php echo isset($_GET['date_to']) ? $_GET['date_to'] : ''; ?>">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="dashboard.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tickets Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3>Tickets</h3>
                <a href="create_ticket.php" class="btn btn-primary">Create New Ticket</a>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>
                                <a href="?sort=ticket_id&order=<?php echo $sort_column === 'ticket_id' && $sort_order === 'ASC' ? 'DESC' : 'ASC'; ?>">
                                    ID 
                                    <?php if ($sort_column === 'ticket_id'): ?>
                                        <i class="bi bi-arrow-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="?sort=subject&order=<?php echo $sort_column === 'subject' && $sort_order === 'ASC' ? 'DESC' : 'ASC'; ?>">
                                    Subject
                                    <?php if ($sort_column === 'subject'): ?>
                                        <i class="bi bi-arrow-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="?sort=status&order=<?php echo $sort_column === 'status' && $sort_order === 'ASC' ? 'DESC' : 'ASC'; ?>">
                                    Status
                                    <?php if ($sort_column === 'status'): ?>
                                        <i class="bi bi-arrow-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="?sort=priority&order=<?php echo $sort_column === 'priority' && $sort_order === 'ASC' ? 'DESC' : 'ASC'; ?>">
                                    Priority
                                    <?php if ($sort_column === 'priority'): ?>
                                        <i class="bi bi-arrow-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Created By</th>
                            <th>
                                <a href="?sort=created_at&order=<?php echo $sort_column === 'created_at' && $sort_order === 'ASC' ? 'DESC' : 'ASC'; ?>">
                                    Created At
                                    <?php if ($sort_column === 'created_at'): ?>
                                        <i class="bi bi-arrow-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?>"></i>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo $ticket['subject']; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $ticket['status'] === 'open' ? 'warning' : 
                                        ($ticket['status'] === 'in_progress' ? 'info' : 'success'); 
                                ?>">
                                    <?php echo ucfirst($ticket['status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $ticket['priority'] === 'high' ? 'danger' : 
                                        ($ticket['priority'] === 'medium' ? 'warning' : 'success'); 
                                ?>">
                                    <?php echo ucfirst($ticket['priority']); ?>
                                </span>
                            </td>
                            <td><?php echo $ticket['username']; ?></td>
                            <td><?php echo $ticket['created_at']; ?></td>
                            <td>
                                <a href="view_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" 
                                   class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
