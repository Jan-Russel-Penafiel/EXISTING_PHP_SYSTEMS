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
$stmt = $conn->prepare("SELECT FirstName, LastName, GmailAccount, Class, Subject, Semester FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $teacher = $result->fetch_assoc();
} else {
    echo "Teacher not found.";
    exit;
}

$stmt->close();

// Fetch available semesters for the dropdown
$semesters = [];
$semesterResult = $conn->query("SELECT DISTINCT Semester FROM lesson_plan");
if ($semesterResult->num_rows > 0) {
    while ($row = $semesterResult->fetch_assoc()) {
        $semesters[] = $row['Semester'];
    }
}

// Get selected semester from dropdown
$selectedSemester = isset($_GET['semester']) ? $_GET['semester'] : 'All';

// Modify SQL query to filter by semester
$search_query = '';
if (isset($_POST['search'])) {
    $search_query = trim($_POST['search']);
}

$sql = "SELECT students.id, students.FirstName, students.LastName, students.Email AS student_email, 
               parents.Email AS parent_email,
               IFNULL(lesson_plan.attendance, 0) AS attendance, 
               IFNULL(lesson_plan.quiz, 0) AS quiz, 
               IFNULL(lesson_plan.assignment, 0) AS assignment, 
               IFNULL(lesson_plan.exam, 0) AS exam, 
               IFNULL(lesson_plan.final_score, 0) AS final_score
        FROM lesson_plan
        LEFT JOIN students ON lesson_plan.id = students.id
        LEFT JOIN parents ON students.id = parents.id";

if ($selectedSemester !== 'All') {
    $sql .= " WHERE lesson_plan.semester = ?";
    if ($search_query != '') {
        $sql .= " AND (students.FirstName LIKE ? OR students.LastName LIKE ?)";
    }
} elseif ($search_query != '') {
    $sql .= " WHERE (students.FirstName LIKE ? OR students.LastName LIKE ?)";
}

$stmt = $conn->prepare($sql);

if ($selectedSemester !== 'All' && $search_query != '') {
    $search_query_like = "%" . $search_query . "%";
    $stmt->bind_param("sss", $selectedSemester, $search_query_like, $search_query_like);
} elseif ($selectedSemester !== 'All') {
    $stmt->bind_param("s", $selectedSemester);
} elseif ($search_query != '') {
    $search_query_like = "%" . $search_query . "%";
    $stmt->bind_param("ss", $search_query_like, $search_query_like);
}

$stmt->execute();
$students_result = $stmt->get_result();

$students_scores = [];
while ($row = $students_result->fetch_assoc()) {
    $students_scores[] = [
        'id' => $row['id'],
        'FirstName' => $row['FirstName'],
        'LastName' => $row['LastName'],
        'student_email' => $row['student_email'],
        'parent_email' => $row['parent_email'],
        'attendance' => $row['attendance'],
        'quiz' => $row['quiz'],
        'assignment' => $row['assignment'],
        'exam' => $row['exam'],
        'final_score' => $row['final_score'],
    ];
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grades - Teacher Dashboard</title>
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

        /* Grade-specific styles */
        .semester-filter {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        select, input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        select:focus, input[type="text"]:focus {
            border-color: #14274e;
            box-shadow: 0 0 0 2px rgba(20, 39, 78, 0.1);
            outline: none;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.08);
            margin-top: 20px;
        }

        th {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 15px;
            font-weight: 500;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        input[type="number"] {
            width: 80px;
            padding: 8px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            text-align: center;
        }

        button {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        .logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            margin-top: 30px;
            font-weight: 600;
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
        <a href="rubrics.php"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php" class="active"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2>Grades for Semester: <?= htmlspecialchars($selectedSemester); ?></h2>

            <!-- Semester Dropdown Filter -->
            <form method="get" action="grade.php">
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

            <!-- Search Bar -->
            <form method="POST">
                <input type="text" name="search" placeholder="Search students by name..." value="<?= htmlspecialchars($search_query); ?>">
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Attendance</th>
                        <th>Quiz</th>
                        <th>Assignment</th>
                        <th>Exam</th>
                        <th>Final Score</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($students_scores as $score): ?>
                    <tr>
                        <td><?= htmlspecialchars($score['FirstName'] . ' ' . $score['LastName']); ?></td>
                        <td><input type="number" data-id="<?= $score['id']; ?>" data-field="attendance" value="<?= htmlspecialchars($score['attendance']); ?>" step="0.1" min="0" max="1320"></td>
                        <td><input type="number" data-id="<?= $score['id']; ?>" data-field="quiz" value="<?= htmlspecialchars($score['quiz']); ?>" step="0.1" min="0" max="100"></td>
                        <td><input type="number" data-id="<?= $score['id']; ?>" data-field="assignment" value="<?= htmlspecialchars($score['assignment']); ?>" step="0.1" min="0" max="100"></td>
                        <td><input type="number" data-id="<?= $score['id']; ?>" data-field="exam" value="<?= htmlspecialchars($score['exam']); ?>" step="0.1" min="0" max="100"></td>
                        <td id="final_score_<?= $score['id']; ?>"><?= htmlspecialchars($score['final_score']); ?>%</td>
                        <td>
        <button type="button" onclick="saveData(<?= $score['id']; ?>)">Save</button>
        <form method="POST">
        <button type="submit" name="send_alert" class="btn btn-danger">Send Alert</button>
    </form>


    </td>


                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function saveData(studentId) {
        let attendance = parseFloat(document.querySelector('[data-id="' + studentId + '"][data-field="attendance"]').value) || 0;
        let quiz = parseFloat(document.querySelector('[data-id="' + studentId + '"][data-field="quiz"]').value) || 0;
        let assignment = parseFloat(document.querySelector('[data-id="' + studentId + '"][data-field="assignment"]').value) || 0;
        let exam = parseFloat(document.querySelector('[data-id="' + studentId + '"][data-field="exam"]').value) || 0;

        // Ensure values are within the valid range
        attendance = Math.min(Math.max(attendance, 0), 1320);
        quiz = Math.min(Math.max(quiz, 0), 2640);
        assignment = Math.min(Math.max(assignment, 0), 3960);
        exam = Math.min(Math.max(exam, 0), 100);

        // Calculate the final score
        let attendanceScore = (attendance / 1320) * 100 * 0.1;
        let quizScore = (quiz / 2640) * 100 * 0.2;
        let assignmentScore = (assignment / 3960) * 100 * 0.3;
        let examScore = (exam / 100) * 100 * 0.4;

        let finalScore = attendanceScore + quizScore + assignmentScore + examScore;
        document.getElementById('final_score_' + studentId).innerText = finalScore.toFixed(2) + '%';

        // Show an alert if final score is below 75%
        if (finalScore < 75) {
            alert('Warning: The final score for ' + document.querySelector('[data-id="' + studentId + '"]').parentElement.children[0].innerText + ' is below 75%.');
        }

        // AJAX request to save the data
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "update_grades.php", true);
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);
                if (!response.success) {
                    alert(response.message);
                } else {
                    alert("Grades saved successfully!");
                }
            }
        };

        let data = JSON.stringify({
            student_id: studentId,
            attendance: attendance,
            quiz: quiz,
            assignment: assignment,
            exam: exam,
            final_score: finalScore
        });

        xhr.send(data);
    }
    </script>
</body>
</html>
