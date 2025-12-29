<?php
session_start();

// Ensure the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch teacher information (Class, Semester, Subject)
$teacher_id = $_SESSION['teacher_id'];
$stmt = $conn->prepare("SELECT Class, Semester, Subject FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc(); // Fetch teacher's class, semester, subject

// Handle deleting a lesson plan
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM lesson_plans WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: lesson_plan.php");
    exit;
}

// Handle editing a lesson plan
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM lesson_plans WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $lesson_plan = $result->fetch_assoc();
}

// Handle updating a lesson plan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_lesson'])) {
    $lesson_id = $_POST['lesson_id'];
    $lesson_title = $_POST['lesson_title'];
    $lesson_date = $_POST['lesson_date'];
    $lesson_description = $_POST['lesson_description'];

    $file_path = $_POST['existing_resources']; // Default to existing file
    if (!empty($_FILES['resources']['name'])) {
        $target_dir = "uploads/";
        $file_path = $target_dir . basename($_FILES['resources']['name']);
        move_uploaded_file($_FILES['resources']['tmp_name'], $file_path);
    }

    $stmt = $conn->prepare("UPDATE lesson_plans SET lesson_title = ?, lesson_date = ?, lesson_description = ?, resources = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $lesson_title, $lesson_date, $lesson_description, $file_path, $lesson_id);
    $stmt->execute();

    header("Location: lesson_plan.php");
    exit;
}

// Fetch all lesson plans
$stmt = $conn->prepare("SELECT * FROM lesson_plans");
$stmt->execute();
$lesson_plans_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lesson Plan - Teacher Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Crimson Text', 'Garamond', serif;
            background: #f8f9fa;
            color: #2c3e50;
        }

        .sidebar {
            background: linear-gradient(180deg, #1a237e 0%, #283593 100%);
            width: 300px;
            height: 100vh;
            padding: 30px 0;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .sidebar h3 {
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.4rem;
            padding: 0 30px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            margin: 4px 0;
        }

        .sidebar a i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 35px;
        }

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid #ffd700;
        }

        .content {
            margin-left: 300px;
            padding: 40px;
            min-height: 100vh;
            background: #f8f9fa;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: transparent;
            padding: 0;
            box-shadow: none;
        }

        /* Form styling */
        .lesson-plan-form {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .lesson-plan-form input,
        .lesson-plan-form textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .lesson-plan-form input:focus,
        .lesson-plan-form textarea:focus {
            border-color: #14274e;
            box-shadow: 0 0 0 2px rgba(20, 39, 78, 0.1);
            outline: none;
        }

        /* Table styling */
        .lesson-plans-list {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 30px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .lesson-plans-list table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .lesson-plans-list th {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 15px;
            text-align: left;
        }

        .lesson-plans-list td {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        /* Button styling */
        .add-new-btn {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .add-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        .actions a {
            padding: 8px 16px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            margin-right: 8px;
            transition: all 0.3s ease;
        }

        .actions .edit {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        }

        .actions .delete {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        /* Responsive styles */
        @media (max-width: 1024px) {
            .sidebar {
                width: 260px;
            }
            
            .content {
                margin-left: 260px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="text-align: center;">Dashboard Menu</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="grading.html"><i class="ri-draft-line"></i> Rubrics Grading</a>
        <a href="display_student.php"><i class="ri-user-line"></i> Students</a>
        <a href="lesson_plan.php" class="active"><i class="ri-book-open-line"></i> Lesson Plan</a>
        <a href="rubrics.php"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2>Lesson Plans for <?php echo htmlspecialchars($teacher['Class']) . ' ' . htmlspecialchars($teacher['Semester']) . ' - ' . htmlspecialchars($teacher['Subject']); ?></h2>

            <?php if (!isset($lesson_plan)): ?>
                <a href="insert_lessonplan.php" class="add-new-btn">
                    <i class="ri-add-line"></i> Add New Lesson Plan
                </a>
            <?php endif; ?>

            <?php if (isset($lesson_plan)): ?>
                <!-- Edit form HTML remains the same, just styled by the new CSS -->
            <?php endif; ?>

            <div class="lesson-plans-list">
                <h3>Existing Lesson Plans</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($plan = $lesson_plans_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($plan['lesson_title']); ?></td>
                                <td><?php echo htmlspecialchars($plan['lesson_date']); ?></td>
                                <td><?php echo htmlspecialchars($plan['lesson_description']); ?></td>
                                <td class="actions">
                                    <a href="lesson_plan.php?edit_id=<?php echo $plan['id']; ?>" class="edit">Edit</a>
                                    <a href="lesson_plan.php?delete_id=<?php echo $plan['id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this lesson plan?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
