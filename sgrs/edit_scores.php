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
$id = $_GET['id'];  // Changed from student_id to id

// Debugging: Check if id and semester are available
echo "Student ID: " . htmlspecialchars($id) . "<br>";
echo "Teacher Semester: " . htmlspecialchars($_SESSION['semester']) . "<br>";

// Get current scores of the student
$stmt = $conn->prepare("SELECT * FROM lesson_plan WHERE id = ? AND semester = ?");
$stmt->bind_param("is", $id, $_SESSION['semester']);
$stmt->execute();
$result = $stmt->get_result();

// Debugging: Check the query result
if ($result->num_rows == 0) {
    echo "No record found for this student in this semester.<br>";
    exit;
}

$current_scores = $result->fetch_assoc();

if (!$current_scores) {
    echo "Student not found.<br>";
    exit;
}

// Handle form submission to update scores
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $attendance = $_POST['attendance'];
    $quiz = $_POST['quiz'];
    $assignment = $_POST['assignment'];
    $exam = $_POST['exam'];

    // Update the lesson_plan table with the new scores
    $update_stmt = $conn->prepare("UPDATE lesson_plan SET attendance = ?, quiz = ?, assignment = ?, exam = ? WHERE id = ?");
    $update_stmt->bind_param("ddddd", $attendance, $quiz, $assignment, $exam, $id);  // Changed student_id to id
    $update_stmt->execute();
    $update_stmt->close();

    header("Location: grades.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Scores</title>
</head>
<body>
    <form method="POST">
        <label for="attendance">Attendance:</label>
        <input type="number" id="attendance" name="attendance" value="<?php echo $current_scores['attendance']; ?>" required><br>

        <label for="quiz">Quiz:</label>
        <input type="number" id="quiz" name="quiz" value="<?php echo $current_scores['quiz']; ?>" required><br>

        <label for="assignment">Assignment:</label>
        <input type="number" id="assignment" name="assignment" value="<?php echo $current_scores['assignment']; ?>" required><br>

        <label for="exam">Exam:</label>
        <input type="number" id="exam" name="exam" value="<?php echo $current_scores['exam']; ?>" required><br>

        <button type="submit">Update Scores</button>
    </form>
</body>
</html>
