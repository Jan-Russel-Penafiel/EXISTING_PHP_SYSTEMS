<?php
require_once 'config/db_connect.php';

// Simple admin authentication (you should implement proper authentication)
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Add this after the delete visitor section
if (isset($_POST['edit_visitor'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE visitors SET name='$name', email='$email', purpose='$purpose', status='$status' WHERE id='$id'";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php");
    exit();
}

// Pagination
$records_per_page = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where_clause = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%'" : "";

// Get total records for pagination
$total_records_sql = "SELECT COUNT(*) as count FROM visitors $where_clause";
$total_records_result = mysqli_query($conn, $total_records_sql);
$total_records = mysqli_fetch_assoc($total_records_result)['count'];
$total_pages = ceil($total_records / $records_per_page);

// Get visitors
$sql = "SELECT * FROM visitors $where_clause ORDER BY visit_date DESC LIMIT $offset, $records_per_page";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Visitor Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Updated color scheme and styling */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --background-color: #f5f6fa;
            --card-color: #ffffff;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Updated header styling */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .dashboard-header h2 {
            color: var(--primary-color);
            font-size: 28px;
            margin: 0;
        }

        /* Updated stats container */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-box {
            background-color: var(--card-color);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-box h3 {
            color: var(--primary-color);
            margin: 0 0 10px 0;
            font-size: 16px;
        }

        .stat-box p {
            color: var(--secondary-color);
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        /* Updated table styling */
        .visitor-table {
            background-color: var(--card-color);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .visitor-table th {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            font-weight: 500;
        }

        .visitor-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        /* Updated button styling */
        .action-buttons a {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            margin-right: 8px;
            font-size: 14px;
        }

        .action-buttons a:nth-child(1) { background-color: var(--secondary-color); }
        .action-buttons a:nth-child(2) { background-color: var(--primary-color); }
        .action-buttons a:nth-child(3) { background-color: var(--success-color); }
        .action-buttons a:nth-child(4) { background-color: var(--accent-color); }

        /* Updated status badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .status-badge.active {
            background-color: #27ae60;
        }

        .status-badge.inactive {
            background-color: #e74c3c;
        }

        /* Updated search box */
        .search-box {
            margin-bottom: 30px;
        }

        .search-box input {
            padding: 12px;
            width: 300px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 15px;
        }

        .search-box button {
            padding: 12px 24px;
            background-color: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        /* Updated modal styling */
        .modal-content {
            border-radius: 10px;
            padding: 30px;
        }

        .edit-form input,
        .edit-form select {
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 15px;
        }

        .edit-form button {
            background-color: var(--success-color);
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
        }

        /* Updated action buttons */
        .scan-btn,
        .track-btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: transform 0.2s;
        }

        .scan-btn:hover,
        .track-btn:hover {
            transform: translateY(-2px);
        }

        /* Add these new styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
        }

        .close {
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .edit-form {
            display: grid;
            gap: 10px;
        }

        .edit-form input, .edit-form select {
            padding: 8px;
            width: 100%;
        }

        .edit-form button {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .track-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 10px;
        }

        .track-btn:hover {
            background-color: #1976D2;
        }

        .scan-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .scan-btn:hover {
            background-color: #45a049;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Visitor Management System</h2>
            <div>
                <a href="qr_scanner.php" class="scan-btn">QR Scanner</a>
                <a href="tracking.php" class="track-btn">Track Visitors</a>
                <a href="logout_admin.php" class="logout-btn">Logout</a>
            </div>
        </div>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <?php
        $today = date('Y-m-d');
        $total_visitors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors"))['count'];
        $today_visitors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE DATE(visit_date) = '$today'"))['count'];
        $active_visitors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE status = 1"))['count'];
        ?>
        
        <div class="stats-container">
            <div class="stat-box">
                <h3>Total Visitors</h3>
                <p><?php echo $total_visitors; ?></p>
            </div>
            <div class="stat-box">
                <h3>Today's Visitors</h3>
                <p><?php echo $today_visitors; ?></p>
            </div>
            <div class="stat-box">
                <h3>Active Visitors</h3>
                <p><?php echo $active_visitors; ?></p>
            </div>
            <div class="stat-box">
                <h3>Current Time</h3>
                <p id="current-time"></p>
            </div>
        </div>
        <!-- Search Box -->
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <!-- Visitors Table -->
        <table class="visitor-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Purpose</th>
                    <th>Visit Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($row['visit_date'])); ?></td>
                    <td>
                        <span class="status-badge <?php echo $row['status'] ? 'active' : 'inactive'; ?>">
                            <?php echo $row['status'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td class="action-buttons">
                        <a href="print.php?id=<?php echo $row['id']; ?>" target="_blank">Print</a>
                        <a href="view_details.php?id=<?php echo $row['id']; ?>">View</a>
                        <a href="#" onclick="openEditModal(<?php echo $row['id']; ?>, 
                            '<?php echo addslashes($row['name']); ?>', 
                            '<?php echo addslashes($row['email']); ?>', 
                            '<?php echo addslashes($row['purpose']); ?>', 
                            '<?php echo $row['status']; ?>')">Edit</a>
                        <a href="delete_visitor.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this visitor?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                   class="<?php echo $page == $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Visitor</h2>
            <form class="edit-form" method="POST" action="">
                <input type="hidden" id="edit_id" name="id">
                <input type="text" id="edit_name" name="name" placeholder="Name" required>
                <input type="email" id="edit_email" name="email" placeholder="Email" required>
                <input type="text" id="edit_purpose" name="purpose" placeholder="Purpose" required>
                <select name="status" id="edit_status">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
                <button type="submit" name="edit_visitor">Update Visitor</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("editModal");
        const span = document.getElementsByClassName("close")[0];

        function openEditModal(id, name, email, purpose, status) {
            document.getElementById("edit_id").value = id;
            document.getElementById("edit_name").value = name;
            document.getElementById("edit_email").value = email;
            document.getElementById("edit_purpose").value = purpose;
            document.getElementById("edit_status").value = status;
            modal.style.display = "block";
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        function updateTime() {
            const timeElement = document.getElementById('current-time');
            const now = new Date();
            
            // Format the date and time
            const formatted = now.toLocaleString('en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            }).replace(',', '');
                
            timeElement.textContent = formatted;
        }

        // Update every second
        setInterval(updateTime, 1000);
        updateTime(); // Initial call
    </script>
</body>
</html> 