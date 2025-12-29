<?php
session_start();
$host = "localhost";
$dbname = "e_event";
$username = "root";
$password = "0922";

$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login_admin.php");  // Redirect to login page if not logged in
    exit();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login_admin.php");
    exit();
}

// Fetch dashboard statistics
$stats = [
    'total_students' => 0,
    'active_events' => 0,
    'upcoming_screenings' => 0,
    'attendance_rate' => 0
];

try {
    // Get total students
    $query = "SELECT COUNT(*) as count FROM students";
    $result = $conn->query($query);
    $stats['total_students'] = $result->fetch_assoc()['count'];

    // Get active events
    $query = "SELECT COUNT(*) as count FROM events WHERE event_date >= CURDATE()";
    $result = $conn->query($query);
    $stats['active_events'] = $result->fetch_assoc()['count'];

    // Get upcoming screenings
    $query = "SELECT COUNT(*) as count FROM screening WHERE screening_date >= CURDATE()";
    $result = $conn->query($query);
    $stats['upcoming_screenings'] = $result->fetch_assoc()['count'];

    // Calculate attendance rate
    $query = "SELECT 
        (COUNT(CASE WHEN status = 'present' THEN 1 END) * 100.0 / COUNT(*)) as rate 
        FROM attendance";
    $result = $conn->query($query);
    $stats['attendance_rate'] = round($result->fetch_assoc()['rate'], 1);

} catch (Exception $e) {
    // Handle any database errors
    error_log("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screening Event Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
       <style>
        :root {
            --primary-color: #003366;    /* Deep navy blue - matching dashboard */
            --accent-color: #CC0000;     /* School red */
            --secondary-color: #006633;  /* Forest green */
            --text-color: #333333;
            --bg-color: #F5F5F5;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        .navbar {
            background: var(--gradient);
            padding: 15px 40px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar .logo {
            display: flex;
            align-items: center;
        }
        .navbar .logo i {
            font-size: 24px;
            margin-right: 10px;
        }
        .navbar .menu {
            display: flex;
            align-items: center;
        }
        .navbar .menu a {
            color: var(--white);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .navbar .menu a:hover,
        .navbar .menu a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        .content {
            padding: 50px 20px;
        }
        .content h1 {
            font-size: 36px;
            margin: 20px 0;
        }
        .container {
            position: relative;
            width: 90%;
            max-width: 1200px;
            margin: 120px auto 50px;
            background-color: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
            border-radius: 20px 20px 0 0;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin: 10px 0;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .table-controls {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px;
            border: 2px solid #eee;
            border-radius: 30px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
            outline: none;
        }

        .filter-controls select {
            padding: 10px 20px;
            border: 2px solid #eee;
            border-radius: 10px;
            margin-left: 10px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-controls select:focus {
            border-color: var(--accent-color);
            outline: none;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        th {
            background: var(--primary-color);
            border-bottom: 3px solid var(--accent-color);
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: rgba(0, 51, 102, 0.05);  /* Light navy blue */
        }

        /* Add animation for table rows */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        tbody tr {
            animation: fadeIn 0.3s ease forwards;
            opacity: 0;
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.2s; }
        tbody tr:nth-child(3) { animation-delay: 0.3s; }
        /* ... and so on */

        /* Responsive improvements */
        @media (max-width: 1024px) {
            .container {
                width: 95%;
                padding: 20px;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .stats-cards {
                grid-template-columns: 1fr;
            }

            .table-controls {
                flex-direction: column;
                gap: 15px;
            }

            .filter-controls select {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
      
        <div class="menu">
            <a href="admin_dashboard.php" class="active">HOME</a>
            <a href="display_student.php">PROFILE</a>
            <a href="display_screening.php">SCREENING SCHEDULE</a>
            <a href="display_event.php">EVENT</a>
            <a href="display_attendance.php">ATTENDANCE</a>
            <a href="accounts.php">ACCOUNTS</a>
            <a href="admin_dashboard.php?logout=true">LOGOUT</a>
        </div>
    </div>

    <div class="content">
        <h1>SCREENING EVENT REGISTRATION</h1>
        <div class="container">
            <div class="welcome-message">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            </div>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>Total Students</h3>
                    <p><?php echo number_format($stats['total_students']); ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Active Events</h3>
                    <p><?php echo number_format($stats['active_events']); ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <h3>Upcoming Screenings</h3>
                    <p><?php echo number_format($stats['upcoming_screenings']); ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Attendance Rate</h3>
                    <p><?php echo $stats['attendance_rate']; ?>%</p>
                </div>
            </div>

            <div class="logout-link">
                <a href="admin_dashboard.php?logout=true">Logout</a>
            </div>
        </div>
    </div>
    <div class="background"></div>
</body>
</html>
