<?php 
session_start();

// Database connection setup
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if a student ID is passed
if (!isset($_GET['id'])) {
    echo "No student ID provided.";
    exit;
}

$student_id = $_GET['id'];

// Fetch student details
$stmt = $conn->prepare("SELECT FirstName, LastName FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
} else {
    echo "Student not found.";
    exit;
}
$stmt->close();

// Fetch grades and lesson plan data
$sql = "SELECT attendance, quiz, assignment, exam, semester, AssessmentDate, final_score
        FROM lesson_plan
        WHERE id = ?";  // Use 'student_id' in the query to match the relationship
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$grades_result = $stmt->get_result();

if ($grades_result->num_rows > 0) {
    $grades = $grades_result->fetch_assoc();
} else {
    echo "No lesson plan data found for this student.";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Grade</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Crimson Text', 'Garamond', serif;
            background: #f8f9fa;
            color: #2c3e50;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 40px;
        }

        h2 {
            margin-bottom: 30px;
            color: #1a237e;
            font-family: 'Montserrat', sans-serif;
        }

        .info-box {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 0, 0, 0.08);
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

        .back-link {
            display: inline-block;
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 30px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Grade Details</h2>
    <div class="info-box">
        <p><strong>Student Name:</strong> <?php echo htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']); ?></p>
        <p><strong>Semester:</strong> <?php echo htmlspecialchars($grades['semester']); ?></p>
        <p><strong>Assessment Date:</strong> <?php echo htmlspecialchars($grades['AssessmentDate']); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Attendance</th>
                <th>Quiz</th>
                <th>Assignment</th>
                <th>Exam</th>
                <th>Final Score</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']); ?></td>
                <td><input type="number" id="attendance_<?= $student_id; ?>" value="<?= htmlspecialchars($grades['attendance']); ?>" readonly></td>
                <td><input type="number" id="quiz_<?= $student_id; ?>" value="<?= htmlspecialchars($grades['quiz']); ?>" readonly></td>
                <td><input type="number" id="assignment_<?= $student_id; ?>" value="<?= htmlspecialchars($grades['assignment']); ?>" readonly></td>
                <td><input type="number" id="exam_<?= $student_id; ?>" value="<?= htmlspecialchars($grades['exam']); ?>" readonly></td>
                <td id="final_score_<?= $student_id; ?>"><?= htmlspecialchars($grades['final_score']); ?>%</td>
                <td><button onclick="saveData(<?= $student_id; ?>)">Reload</button></td>
            </tr>
        </tbody>
    </table>

    <a href="parent_dashboard.php" class="back-link">Back to Dashboard</a>
</div>

<script>
function saveData(studentId) {
    let attendance = parseFloat(document.querySelector('#attendance_' + studentId).value) || 0;
    let quiz = parseFloat(document.querySelector('#quiz_' + studentId).value) || 0;
    let assignment = parseFloat(document.querySelector('#assignment_' + studentId).value) || 0;
    let exam = parseFloat(document.querySelector('#exam_' + studentId).value) || 0;

    // Ensure values are within the valid range
    attendance = Math.min(Math.max(attendance, 0), 1320);  
    quiz = Math.min(Math.max(quiz, 0), 2640);
    assignment = Math.min(Math.max(assignment, 0), 3960);
    exam = Math.min(Math.max(exam, 0), 100);

    // Calculate final score
    let finalScore = (attendance / 1320) * 100 * 0.1 + (quiz / 2640) * 100 * 0.2 + (assignment / 3960) * 100 * 0.3 + (exam / 100) * 100 * 0.4;
    document.getElementById('final_score_' + studentId).innerText = finalScore.toFixed(2) + '%';

    // AJAX request to save data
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
