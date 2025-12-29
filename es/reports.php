<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';
$currentPage = 'reports';
// Get enrollment statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$active_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses WHERE status = 'active'"))['count'];
$total_enrollments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments"))['count'];

// Get course-wise enrollment data
$course_enrollments = mysqli_query($conn, "
    SELECT c.name, COUNT(e.id) as enrollment_count
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    GROUP BY c.id
    ORDER BY enrollment_count DESC
");

// Get monthly enrollment trend
$monthly_trend = mysqli_query($conn, "
    SELECT DATE_FORMAT(enrollment_date, '%Y-%m') as month, COUNT(*) as count
    FROM enrollments
    GROUP BY month
    ORDER BY month DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports - Enrollment System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
         :root {
            --primary-color: #0f172a;
            --primary-hover: #1e293b;
            --secondary-color: #3b82f6;
            --accent-color: #f59e0b;
            --background-start: #f8fafc;
            --background-end: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid var(--border-color);
            padding: 2rem;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .logo-section .admin-logo {
            background: var(--primary-color);
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-section .admin-logo i {
            color: white;
            font-size: 1.5rem;
        }

        .logo-section .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-secondary);
            padding: 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: var(--background-start);
            color: var(--primary-color);
        }

        .nav-links a.active {
            background: var(--primary-color);
            color: white;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .welcome-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-title {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-value {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .logout-btn {
            color: #ef4444;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: auto;
            padding: 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #fee2e2;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 1rem;
            }

            .main-content {
                padding: 1rem;
            }
        }
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .report-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .report-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .enrollment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .enrollment-table th,
        .enrollment-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .enrollment-table th {
            font-weight: 600;
            color: var(--text-secondary);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo-section">
                <div class="admin-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="logo-text">Enrollment System</div>
            </div>

            <nav class="nav-links">
        <a href="dashboard.php" <?php echo ($currentPage === 'dashboard') ? 'class="active"' : ''; ?>>
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="students.php" <?php echo ($currentPage === 'students') ? 'class="active"' : ''; ?>>
            <i class="fas fa-users"></i>
            <span>Manage Students</span>
        </a>
        <a href="courses.php" <?php echo ($currentPage === 'courses') ? 'class="active"' : ''; ?>>
            <i class="fas fa-book"></i>
            <span>Courses</span>
        </a>
        <a href="enrollments.php" <?php echo ($currentPage === 'enrollments') ? 'class="active"' : ''; ?>>
            <i class="fas fa-calendar-alt"></i>
            <span>Enrollments</span>
        </a>
        <a href="applications.php" <?php echo ($currentPage === 'applications') ? 'class="active"' : ''; ?>>
            <i class="fas fa-file-alt"></i>
            <span>Applications</span>
        </a>
        <a href="reports.php" <?php echo ($currentPage === 'reports') ? 'class="active"' : ''; ?>>
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>
        <a href="settings.php" <?php echo ($currentPage === 'settings') ? 'class="active"' : ''; ?>>
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </nav>

    <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</div>        

        <div class="main-content">
            <div class="header">
                <div class="welcome-text">Reports & Analytics</div>
            </div>

            <div class="reports-grid">
                <div class="report-card">
                    <div class="report-title">Total Students</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                </div>
                <div class="report-card">
                    <div class="report-title">Active Courses</div>
                    <div class="stat-value"><?php echo $active_courses; ?></div>
                </div>
                <div class="report-card">
                    <div class="report-title">Total Enrollments</div>
                    <div class="stat-value"><?php echo $total_enrollments; ?></div>
                </div>
            </div>

            <div class="chart-container">
                <div class="report-title">Monthly Enrollment Trend</div>
                <canvas id="enrollmentTrend"></canvas>
            </div>

            <div class="report-card">
                <div class="report-title">Course-wise Enrollments</div>
                <table class="enrollment-table">
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Total Enrollments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($course_enrollments)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo $row['enrollment_count']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Monthly Enrollment Trend Chart
        const monthlyData = <?php 
            $labels = [];
            $data = [];
            while ($row = mysqli_fetch_assoc($monthly_trend)) {
                $labels[] = date('M Y', strtotime($row['month'] . '-01'));
                $data[] = $row['count'];
            }
            echo json_encode(['labels' => $labels, 'data' => $data]);
        ?>;

        new Chart(document.getElementById('enrollmentTrend'), {
            type: 'line',
            data: {
                labels: monthlyData.labels,
                datasets: [{
                    label: 'Enrollments',
                    data: monthlyData.data,
                    borderColor: '#3b82f6',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>