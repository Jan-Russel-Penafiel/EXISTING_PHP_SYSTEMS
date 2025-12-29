<?php
// File: display_student.php

session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

// Database connection details
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch teacher's information
$teacher_id = $_SESSION['teacher_id'];
$teacherClass = '';
$teacherSubject = '';
$teacherSemester = '';

// Fetch teacher's information
$stmt = $conn->prepare("SELECT Class, Subject, Semester FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$stmt->bind_result($teacherClass, $teacherSubject, $teacherSemester);
$stmt->fetch();
$stmt->close();

// Get selected semester from the dropdown (default to "All" if not set)
$selectedSemester = isset($_GET['semester']) ? $_GET['semester'] : 'All';

// Fetch students based on selected semester
$students = [];
$query = "SELECT * FROM students";
if ($selectedSemester !== 'All') {
    $query .= " WHERE Semester = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $selectedSemester);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

// Renumber students (optional)
$new_num = 1; // Start renumbering from 1
foreach ($students as $student) {
    $old_num = $student['id'];
    
    // Update student ID
    $updateQuery = "UPDATE students SET id = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ii", $new_num, $old_num);
    $updateStmt->execute();
    
    $new_num++; // Increment for the next student
}

// Close the update statement
if (isset($updateStmt)) {
    $updateStmt->close();
}

// Fetch distinct semesters for the dropdown
$semesters = [];
$semesterResult = $conn->query("SELECT DISTINCT Semester FROM students");
if ($semesterResult->num_rows > 0) {
    while ($row = $semesterResult->fetch_assoc()) {
        $semesters[] = $row['Semester'];
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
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
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: #1a237e;
        }

        /* Updated table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #f8f9fa;
            color: #14274e;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Updated form styles */
        form {
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            margin-top: 8px;
        }

        /* Updated button styles */
        .add-student-button {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 20px 0;
            text-align: center;
        }

        .add-student-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        /* Action links styling */
        .action-links a {
            color: #1a237e;
            text-decoration: none;
            margin: 0 5px;
            padding: 5px 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .action-links a:hover {
            background: rgba(26, 35, 126, 0.1);
        }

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
        <h3>Dashboard Menu</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="grading.html"><i class="ri-draft-line"></i> Rubrics Grading</a>
        <a href="display_student.php" class="active"><i class="ri-user-line"></i> Students</a>
        <a href="lesson_plan.php"><i class="ri-book-open-line"></i> Lesson Plan</a>
        <a href="rubrics.php"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2>Student Management</h2>
            <form method="get" action="display_student.php">
                <label for="semester">Filter by Semester:</label>
                <select name="semester" id="semester" onchange="this.form.submit()">
                    <!-- Default "All" Option -->
                    <option value="All" <?php echo $selectedSemester === 'All' ? 'selected' : ''; ?>>All</option>

                    <!-- Add hardcoded semesters -->
                  
                  
                    <?php foreach ($semesters as $semester) { ?>
                        <option value="<?php echo htmlspecialchars($semester); ?>" <?php echo $selectedSemester === $semester ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($semester); ?>
                        </option>
                    <?php } ?>

                    <option value="Grade 11 - 2nd Semester" <?php echo $selectedSemester === 'Grade 11 - 2nd Semester' ? 'selected' : ''; ?>>
                        Grade 11 - 2nd Semester
                    </option>
                    <option value="Grade 12 - 1st Semester" <?php echo $selectedSemester === 'Grade 12 - 1st Semester' ? 'selected' : ''; ?>>
                        Grade 12 - 1st Semester
                    </option>
                    <option value="Grade 12 - 2nd Semester" <?php echo $selectedSemester === 'Grade 12 - 2nd Semester' ? 'selected' : ''; ?>>
                        Grade 12 - 2nd Semester
                    </option>
                    <!-- Dynamically generated semesters from database -->
                 
                  
                </select>
            </form>

            <h3>Student List</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Gmail Account</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Grade & Semester</th>
                </tr>
                <?php foreach ($students as $student) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['id']); ?></td>
                        <td><?php echo htmlspecialchars($student['FirstName']); ?></td>
                        <td><?php echo htmlspecialchars($student['LastName']); ?></td>
                        <td><?php echo htmlspecialchars($student['Email']); ?></td>
                        <td><?php echo htmlspecialchars($student['Class']); ?></td>
                        <td><?php echo htmlspecialchars($student['Subject']); ?></td>
                        <td><?php echo htmlspecialchars($student['Semester']); ?></td>
                        <td>
                            <a href="edit_student.php?id=<?php echo $student['id']; ?>">Edit</a> |
                            <a href="delete_student.php?id=<?php echo $student['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <a href="insert_student.php" class="add-student-button">Add New Student</a>
        </div>
    </div>
</body>
</html>