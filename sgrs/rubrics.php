<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$teacher_id = $_SESSION['teacher_id'];
$teacherClass = '';
$teacherSemester = '';

// Fetch teacher's class and semester
$stmt = $conn->prepare("SELECT Class, Semester FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$stmt->bind_result($teacherClass, $teacherSemester);
$stmt->fetch();
$stmt->close();

// Fetch students for dropdown
$students = [];
$result = $conn->query("SELECT id, FirstName, LastName FROM students WHERE Class = '$teacherClass'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['Attendance']) && isset($_POST['AssessmentDate'])) {

        $studentId = $_POST['id'];
        $attendance = $_POST['Attendance'];
        $assessmentDate = $_POST['AssessmentDate'];  // Capture the selected date

        // Check if a record already exists for this student
        $stmt = $conn->prepare("SELECT Attendance FROM lesson_plan WHERE id = ? AND Semester = ? AND Class = ?");
        $stmt->bind_param("iss", $studentId, $teacherSemester, $teacherClass);
        $stmt->execute();
        $stmt->bind_result($existingAttendance);
        $stmt->fetch();
        $stmt->close();

        if ($existingAttendance !== null) {
            // Record exists, sum the attendance values
            $newAttendance = $existingAttendance + $attendance;

            // Update attendance
            $stmt = $conn->prepare("UPDATE lesson_plan SET Attendance = ?, AssessmentDate = ? WHERE id = ? AND Semester = ? AND Class = ?");
            $stmt->bind_param("dssss", $newAttendance, $assessmentDate, $studentId, $teacherSemester, $teacherClass);

            if ($stmt->execute()) {
                $message = "Attendance updated successfully (attendance summed)!";
            } else {
                $message = "Error updating attendance: " . $stmt->error;
            }
        } else {
            // Insert new record if no existing record
            $stmt = $conn->prepare("INSERT INTO lesson_plan (id, Attendance, Semester, Class, AssessmentDate) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("idsss", $studentId, $attendance, $teacherSemester, $teacherClass, $assessmentDate);

            if ($stmt->execute()) {
                $message = "Attendance added successfully!";
            } else {
                $message = "Error adding attendance: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        $message = "Please fill out all required fields!";
    }
}

// Fetch attendance with student names
$scores = [];
$query = "
    SELECT lp.*, s.FirstName, s.LastName 
    FROM lesson_plan lp 
    INNER JOIN students s ON lp.id = s.id 
    WHERE lp.Class='$teacherClass' AND lp.Semester='$teacherSemester'";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $scores[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Management</title>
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

        /* Table styles */
        table {
            width: 100%;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
            overflow: hidden;
        }

        table th {
            background: #1a237e;
            color: white;
            padding: 15px;
            font-weight: 500;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        /* Form styles */
        form {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #14274e;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            border-color: #14274e;
            box-shadow: 0 0 0 2px rgba(20, 39, 78, 0.1);
            outline: none;
        }

        input[type="submit"] {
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
            width: auto;
            min-width: 200px;
            margin: 20px auto;
            display: block;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        /* Message styling */
        .message {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
        <a href="lesson_plan.php"><i class="ri-book-open-line"></i> Lesson Plan</a>
        <a href="rubrics.php" class="active"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2>Attendance Management</h2>

            <?php if (isset($message)) { echo "<div class='message'>$message</div>"; } ?>

            <h3>Existing Attendance Records</h3>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Attendance</th>
                        <th>Assessment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scores as $score): ?>
                        <tr>
                            <td><?= $score['FirstName'] . ' ' . $score['LastName'] ?></td>
                            <td><?= $score['Attendance'] ?></td>
                            <td><?= $score['AssessmentDate'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            
            <form method="post" action="">
                <div class="form-group">
                    <label for="id">Student:</label>
                    <select id="id" name="id" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['id'] ?>"><?= $student['FirstName'] . ' ' . $student['LastName'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="Attendance">Attendance:</label>
                    <input type="number" id="Attendance" name="Attendance" required min="0" max="100" step="0.1">
                </div>

                <div class="form-group">
                    <label for="AssessmentDate">Assessment Date:</label>
                    <input type="date" id="AssessmentDate" name="AssessmentDate" required>
                </div>

                <input type="submit" value="Submit">
            </form>

        </div>

        
    </div>
</body>
</html>
