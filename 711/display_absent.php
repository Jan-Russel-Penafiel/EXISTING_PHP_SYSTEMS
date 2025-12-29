<?php
// Database connection
$host = "localhost"; // Change if necessary
$dbname = "sytem1"; // Replace with your database name
$user = "root"; // Replace with your database username
$password = "0922"; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch users with "Absent" status and their schedules (time_in, time_out) from employee_schedules table
try {
    $stmt = $pdo->query("SELECT es.id, u.username, es.time_in, es.time_out, u.created_at, es.status
                         FROM employee_schedules es
                         JOIN users u ON es.user_id = u.id
                         WHERE u.role = 'employee' AND es.status = 'Absent'"); // Filter for "Absent" status
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error retrieving users and schedules: " . $e->getMessage());
}

// Function to format the date to a readable format
function formatDate($createdAt) {
    return date("Y-m-d", strtotime($createdAt)); // Format as YYYY-MM-DD
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Employee Absences</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --seven-green: #008161;
            --seven-orange: #FF7A00;
            --seven-red: #ED1C24;
            --dark-green: #004c39;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            background: #f5f5f5;
        }

        /* Updated Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--seven-green) 0%, var(--dark-green) 100%);
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header img {
            max-width: 150px;
            margin-bottom: 15px;
        }

        .sidebar h2 {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            padding: 0;
            margin: 5px 15px;
        }

        .sidebar ul li a {
            padding: 12px 20px;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        /* Content Area */
        .content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
        }

        .content h2 {
            color: var(--seven-green);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .content h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--seven-orange);
            margin-top: 10px;
            border-radius: 2px;
        }

        /* Records Container */
        .records-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--seven-red);
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
        }

        th {
            background: var(--seven-green);
            color: white;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(237, 28, 36, 0.1);
            color: var(--seven-red);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/40/7-eleven_logo.svg/200px-7-eleven_logo.svg.png" 
                 alt="7-Eleven Logo">
            <h2>Admin Portal</h2>
        </div>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-home"></i>Dashboard</a></li>
            <li><a href="display_schedule.php"><i class="fas fa-calendar-alt"></i>Schedule</a></li>
            <li><a href="display_users.php"><i class="fas fa-users"></i>Employees</a></li>
            <li><a href="display_inout.php"><i class="fas fa-clock"></i>IN & OUT</a></li>
            <li><a href="display_absent.php"><i class="fas fa-user-times"></i>Absences</a></li>
            <li><a href="display_overtime.php"><i class="fas fa-business-time"></i>Overtimes</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <h2>Employee Absences</h2>
        
        <div class="records-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= (new DateTime($user['time_in']))->format('h:i A') ?></td>
                                <td><?= (new DateTime($user['time_out']))->format('h:i A') ?></td>
                                <td><?= formatDate($user['created_at']) ?></td>
                                <td><span class="status-badge"><?= htmlspecialchars($user['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;padding:20px;">No absences recorded.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
