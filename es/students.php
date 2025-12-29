<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$currentPage = 'students';
require_once 'db.php';

// Handle student actions (add, edit, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                mysqli_query($conn, "INSERT INTO students (name, email) VALUES ('$name', '$email')");
                break;
            case 'edit':
                $id = mysqli_real_escape_string($conn, $_POST['id']);
                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                mysqli_query($conn, "UPDATE students SET name = '$name', email = '$email' WHERE id = '$id'");
                break;
            case 'delete':
                $id = mysqli_real_escape_string($conn, $_POST['id']);
                
                // First check if student has any applications
                $check_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM applications WHERE student_id = '$id'");
                $has_applications = mysqli_fetch_assoc($check_result)['count'] > 0;
                
                if ($has_applications) {
                    // Store error message in session
                    $_SESSION['error'] = "Cannot delete student because they have existing applications.";
                } else {
                    // Start transaction
                    mysqli_begin_transaction($conn);
                    try {
                        // Delete the student
                        mysqli_query($conn, "DELETE FROM students WHERE id = '$id'");
                        
                        // Renumber remaining students
                        $update_query = "SET @count = 0;
                                       UPDATE students 
                                       SET id = @count:= @count + 1 
                                       ORDER BY created_at";
                        mysqli_multi_query($conn, $update_query);
                        
                        // Clear out any remaining result sets
                        while (mysqli_next_result($conn)) {;}
                        
                        mysqli_commit($conn);
                        $_SESSION['success'] = "Student deleted successfully.";
                    } catch (Exception $e) {
                        mysqli_rollback($conn);
                        $_SESSION['error'] = "Error occurred while deleting student.";
                    }
                }
                break;
        }
    }
}

// Get students list
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC");
$students = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students - Enrollment System</title>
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
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .students-table th,
        .students-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .students-table th {
            font-weight: 600;
            color: var(--text-secondary);
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .add-btn {
            background: var(--primary-color);
            color: white;
        }

        .edit-btn {
            background: var(--secondary-color);
            color: white;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            margin: 2rem auto;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #ef4444;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Include the same sidebar as dashboard.php -->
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
                <div class="welcome-text">Manage Students</div>
                <button class="action-btn add-btn" onclick="showAddModal()">
                    <i class="fas fa-plus"></i> Add Student
                </button>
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

            <div class="content-card">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Enrolled Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['id']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($student['created_at'])); ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="editStudent(<?php echo $student['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete-btn" onclick="deleteStudent(<?php echo $student['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>Add New Student</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <button type="submit" class="action-btn add-btn">Add Student</button>
                <button type="button" class="action-btn" onclick="hideAddModal()">Cancel</button>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit Student</h2>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_student_id">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>
                <button type="submit" class="action-btn edit-btn">Update Student</button>
                <button type="button" class="action-btn" onclick="hideEditModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function showAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        function hideAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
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

        function showEditModal() {
            document.getElementById('editModal').style.display = 'block';
        }

        function hideEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function editStudent(id) {
            // Find the student's current data from the table
            const row = event.target.closest('tr');
            const name = row.cells[1].textContent;
            const email = row.cells[2].textContent;
            
            // Populate the edit form
            document.getElementById('edit_student_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            
            showEditModal();
        }
    </script>
</body>
</html>
