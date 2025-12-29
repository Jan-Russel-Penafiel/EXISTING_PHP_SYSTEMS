<?php
// Database connection (optional, if dashboard pulls any data)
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

// Fetch data if needed, e.g., total employees, total hours worked, etc.
$totalEmployees = 0;
$totalPresent = 0;
$totalAbsent = 0;

try {
    // Get total number of employees with role 'employee'
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'employee'");
    if ($stmt) {
        $totalEmployees = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } else {
        throw new Exception("Error fetching total employees");
    }

    // Get total number of employees marked as 'Present' from employee_schedule
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM employee_schedules WHERE status = 'Present'");
    if ($stmt) {
        $totalPresent = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } else {
        throw new Exception("Error fetching total present employees");
    }

    // Get total number of employees marked as 'Absent' from employee_schedule
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM employee_schedules WHERE status = 'Absent'");
    if ($stmt) {
        $totalAbsent = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } else {
        throw new Exception("Error fetching total absent employees");
    }
} catch (Exception $e) {
    // Handle error if needed
    $totalEmployees = "Error: " . $e->getMessage();
    $totalPresent = "Error: " . $e->getMessage();
    $totalAbsent = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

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
            padding: 0;
            display: flex;
            background: #f5f5f5;
        }

        /* Updated Sidebar styling */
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

        /* Main content area */
        .content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            min-height: 100vh;
        }

        .welcome-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--seven-orange);
        }

        .welcome-header h2 {
            color: var(--seven-green);
            margin: 0;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid var(--seven-green);
        }

        .dashboard-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .dashboard-item {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
        }

        .dashboard-item.default::before {
            background: var(--seven-green);
        }

        .dashboard-item.present::before {
            background: var(--seven-orange);
        }

        .dashboard-item.absent::before {
            background: var(--seven-red);
        }

        .dashboard-item:hover {
            transform: translateY(-5px);
        }

        .dashboard-item h4 {
            color: #333;
            margin: 0 0 15px 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .dashboard-item i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--seven-green);
        }

        .dashboard-item.present i {
            color: var(--seven-orange);
        }

        .dashboard-item.absent i {
            color: var(--seven-red);
        }

        .dashboard-item span {
            font-size: 2rem;
            font-weight: 800;
            color: #333;
            display: block;
            margin-top: 10px;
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
            <li><a href="logout.php"><i class="fas fa-sign-outalt"></i>Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="welcome-header">
            <h2>Welcome to 7-Eleven Admin Dashboard</h2>
        </div>

        <div class="dashboard-card">
            <h3>System Overview</h3>
            <p>Monitor and manage employee attendance, schedules, and performance metrics.</p>
        </div>

        <div class="dashboard-summary">
            <div class="dashboard-item default">
                <i class="fas fa-users"></i>
                <h4>Total Employees</h4>
                <span><?= htmlspecialchars($totalEmployees) ?></span>
            </div>
            <div class="dashboard-item present">
                <i class="fas fa-user-check"></i>
                <h4>Present Today</h4>
                <span><?= htmlspecialchars($totalPresent) ?></span>
            </div>
            <div class="dashboard-item absent">
                <i class="fas fa-user-times"></i>
                <h4>Absent Today</h4>
                <span><?= htmlspecialchars($totalAbsent) ?></span>
            </div>
        </div>
    </div>
</body>
</html>
