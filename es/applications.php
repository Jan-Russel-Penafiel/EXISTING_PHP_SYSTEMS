<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';
$currentPage = 'applications';

// Handle application actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                // Auto-add logic for the first available student and course
                $available_student = mysqli_query($conn, "
                    SELECT id FROM students 
                    WHERE id NOT IN (SELECT student_id FROM applications) 
                    LIMIT 1
                ")->fetch_assoc();
                
                $available_course = mysqli_query($conn, "
                    SELECT id FROM courses 
                    LIMIT 1
                ")->fetch_assoc();
                
                if ($available_student && $available_course) {
                    $stmt = $conn->prepare("INSERT INTO applications (student_id, course_id, status) VALUES (?, ?, 'pending')");
                    $stmt->bind_param("ii", $available_student['id'], $available_course['id']);
                    $stmt->execute();
                }
                break;
            case 'update_status':
                $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
                $stmt->bind_param("si", $_POST['status'], $_POST['id']);
                $stmt->execute();
                break;
            case 'delete':
                // Start transaction
                mysqli_begin_transaction($conn);
                try {
                    // Delete the application
                    $stmt = $conn->prepare("DELETE FROM applications WHERE id = ?");
                    $stmt->bind_param("i", $_POST['id']);
                    $stmt->execute();
                    
                    // Renumber remaining applications
                    $update_query = "
                        SET @count = 0;
                        ALTER TABLE applications AUTO_INCREMENT = 1;
                        UPDATE applications 
                        SET id = (@count:= @count + 1) 
                        ORDER BY id;
                    ";
                    mysqli_multi_query($conn, $update_query);
                    
                    // Clear out any remaining result sets
                    while (mysqli_next_result($conn)) {;}
                    
                    mysqli_commit($conn);
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    $_SESSION['error'] = "Error occurred while deleting application.";
                }
                break;
        }
    }
}

// Get applications with student details
$result = mysqli_query($conn, "
    SELECT a.*, s.name as student_name, s.email as student_email, c.name as course_name 
    FROM applications a
    JOIN students s ON a.student_id = s.id
    JOIN courses c ON a.course_id = c.id
    ORDER BY a.id DESC
");
$applications = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get students for dropdown
$students_result = mysqli_query($conn, "
    SELECT id, name, email 
    FROM students 
    WHERE id NOT IN (SELECT student_id FROM applications)
");
$available_students = mysqli_fetch_all($students_result, MYSQLI_ASSOC);

// Get courses for dropdown
$courses_result = mysqli_query($conn, "SELECT * FROM courses");
$available_courses = mysqli_fetch_all($courses_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Applications - Enrollment System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            color: red;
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
        }        .applications-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }

        .applications-table th,
        .applications-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .applications-table th {
            background: var(--background-start);
            font-weight: 600;
            color: var(--text-secondary);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 2rem;
            border-radius: 16px;
            width: 80%;
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .add-btn {
            background: var(--secondary-color);
            color: white;
        }

        .delete-btn {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-btn:hover {
            opacity: 0.9;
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
                <div class="welcome-text">Student Applications</div>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="action-btn add-btn">
                        <i class="fas fa-plus"></i> New Application
                    </button>
                </form>
            </div>

            <div class="content-card">
                <table class="applications-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $application): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($application['id']); ?></td>
                            <td><?php echo htmlspecialchars($application['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($application['student_email']); ?></td>
                            <td><?php echo htmlspecialchars($application['course_name']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $application['status']; ?>">
                                    <?php echo ucfirst($application['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($application['status'] === 'pending'): ?>
                                    <button class="action-btn add-btn" onclick="updateStatus(<?php echo $application['id']; ?>, 'approved')">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="action-btn delete-btn" onclick="updateStatus(<?php echo $application['id']; ?>, 'rejected')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                    <?php endif; ?>
                                    <button class="action-btn delete-btn" onclick="deleteApplication(<?php echo $application['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(id, status) {
            if (confirm('Are you sure you want to ' + status + ' this application?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="status" value="${status}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteApplication(id) {
            if (confirm('Are you sure you want to delete this application?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html> 