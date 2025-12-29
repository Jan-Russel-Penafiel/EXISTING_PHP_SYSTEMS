<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$currentPage = 'enrollments';
require_once 'db.php';

// Initialize message array
$messages = [];

// Pagination settings
$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Handle enrollment actions with error handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add':
                    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
                    $course_id = mysqli_real_escape_string($conn, $_POST['course_id']);
                    
                    // Check for existing enrollment
                    $check_sql = "SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?";
                    $stmt = mysqli_prepare($conn, $check_sql);
                    mysqli_stmt_bind_param($stmt, "ii", $student_id, $course_id);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    
                    if (mysqli_num_rows($result) > 0) {
                        throw new Exception("Student is already enrolled in this course.");
                    }
                    
                    // Add new enrollment
                    $sql = "INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES (?, ?, CURDATE())";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, "ii", $student_id, $course_id);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $messages[] = ['type' => 'success', 'text' => 'Enrollment added successfully.'];
                    } else {
                        throw new Exception("Failed to add enrollment.");
                    }
                    break;
                
                case 'delete':
                    $id = mysqli_real_escape_string($conn, $_POST['id']);
                    $sql = "DELETE FROM enrollments WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, "i", $id);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $messages[] = ['type' => 'success', 'text' => 'Enrollment deleted successfully.'];
                    } else {
                        throw new Exception("Failed to delete enrollment.");
                    }
                    break;
            }
        } catch (Exception $e) {
            $messages[] = ['type' => 'error', 'text' => $e->getMessage()];
        }
    }
}

// Get total number of records for pagination
$total_records_sql = "SELECT COUNT(*) as count FROM enrollments";
$total_records_result = mysqli_query($conn, $total_records_sql);
$total_records = mysqli_fetch_assoc($total_records_result)['count'];
$total_pages = ceil($total_records / $records_per_page);

// Modified getEnrollments function with pagination
function getEnrollments($conn, $offset, $records_per_page) {
    $sql = "SELECT e.*, s.name as student_name, c.name as course_name 
            FROM enrollments e 
            JOIN students s ON e.student_id = s.id 
            JOIN courses c ON e.course_id = c.id 
            ORDER BY e.enrollment_date DESC 
            LIMIT ?, ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $offset, $records_per_page);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// Get available students and courses
$students = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name");
$courses = mysqli_query($conn, "SELECT id, name FROM courses WHERE status = 'active' ORDER BY name");

// Set current page for sidebar
$currentPage = 'enrollments';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Enrollments</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Use the same CSS as dashboard.php -->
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
    --error-color: #ef4444;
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
    color: var(--error-color);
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
        /* Additional styles for enrollments page */
        .content-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .enrollment-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .enrollment-form select, .enrollment-form button {
            padding: 0.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .enrollment-form button {
            background: var(--secondary-color);
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            background: #ef4444;
            color: white;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .pagination a {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: white;
            border: 1px solid var(--border-color);
            text-decoration: none;
            color: var(--text-primary);
        }

        .pagination a.active {
            background: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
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
                <div class="welcome-text">Manage Enrollments</div>
                <div class="user-profile">
                    <i class="fas fa-user-circle fa-lg"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>

            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>">
                        <?php echo htmlspecialchars($message['text']); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="content-card">
                <h2>Add New Enrollment</h2>
                <form method="POST" class="enrollment-form">
                    <input type="hidden" name="action" value="add">
                    <select name="student_id" required>
                        <option value="">Select Student</option>
                        <?php while($student = mysqli_fetch_assoc($students)): ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo htmlspecialchars($student['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="course_id" required>
                        <option value="">Select Course</option>
                        <?php while($course = mysqli_fetch_assoc($courses)): ?>
                            <option value="<?php echo $course['id']; ?>">
                                <?php echo htmlspecialchars($course['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit">Add Enrollment</button>
                </form>
            </div>

            <div class="content-card">
                <h2>Current Enrollments</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Enrollment Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $enrollments = getEnrollments($conn, $offset, $records_per_page);
                        while($enrollment = mysqli_fetch_assoc($enrollments)):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($enrollment['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
                            <td><?php echo htmlspecialchars($enrollment['enrollment_date']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $enrollment['id']; ?>">
                                    <button type="submit" class="action-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <?php if ($total_pages > 1): ?>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" 
                               class="<?php echo ($page === $i) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 