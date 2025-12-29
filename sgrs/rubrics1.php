<?php
// lesson_plan.php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Database connection
$host = 'localhost';
$db = 'sgrs'; // Replace with your database name
$user = 'root'; // Replace with your database username
$pass = '0922'; // Replace with your database password

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for recording attendance, quiz, assignment, and exam
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $attendance = $_POST['attendance'];
    $quiz = $_POST['quiz'];
    $assignment = $_POST['assignment'];
    $exam = $_POST['exam'];
    $subject = $_POST['subject'];  // New subject field

    $date = date('Y-m-d H:i:s'); // Get the current date and time in the proper format
    $sql = "INSERT INTO lesson_plan (student_id, attendance, quiz, assignment, exam, date, subject) 
            VALUES ('$student_id', '$attendance', '$quiz', '$assignment', '$exam', '$date', '$subject')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}


// Fetch students and their lesson plan records
$sql_students = "SELECT * FROM students";
$students = $conn->query($sql_students);

$sql_records = "
    SELECT students.name, students.subject, lesson_plan.* 
    FROM lesson_plan 
    JOIN students ON lesson_plan.student_id = students.id
    ORDER BY lesson_plan.date DESC";
$records = $conn->query($sql_records);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesson Plan</title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #007BFF;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 10px 0;
            padding: 10px;
            border-radius: 4px;
        }

        .sidebar a:hover {
            background-color: #0056b3;
        }

        .sidebar .logout {
            background-color: #ff4d4d;
        }

        .sidebar .logout:hover {
            background-color: #cc0000;
        }

        .content {
            margin-left: 270px;
            padding: 20px;
            width: 100%;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
   <!-- Sidebar -->
   <div class="sidebar">
        <h2>Dashboard</h2>
        <a href="dashboard.php">Home</a>
        <a href="display_student.php">Students</a>
        <a href="rubrics.php">Rubrics</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="container">
            <h1>Lesson Plan Records</h1>
            <form method="POST" action="">
    <label for="student_id">Student:</label>
    <select name="student_id" class="form-control" required>
        <option value="">Select a student</option>
        <?php while ($student = $students->fetch_assoc()): ?>
            <option value="<?php echo $student['id']; ?>" data-subject="<?php echo htmlspecialchars($student['subject']); ?>">
                <?php echo htmlspecialchars($student['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="subject">Subject:</label>
    <input type="text" id="subject" name="subject" class="form-control" required readonly>

    <label for="date">Date:</label>
    <input type="datetime-local" name="date" class="form-control" required>

    <label for="attendance">Attendance:</label>
    <input type="number" name="attendance" class="form-control" required>

    <label for="quiz">Quiz:</label>
    <input type="number" name="quiz" class="form-control" required>

    <label for="assignment">Assignment:</label>
    <input type="number" name="assignment" class="form-control" required>

    <label for="exam">Exam:</label>
    <input type="number" name="exam" class="form-control" required>

    <button type="submit" class="btn">Submit</button>
</form>

            <h2>Records</h2>
            <?php if ($records->num_rows > 0): ?>
                <table>
    <thead>
        <tr>
            <th>Student Name</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Attendance</th>
            <th>Quiz</th>
            <th>Assignment</th>
            <th>Exam</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($record = $records->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($record['name']); ?></td>
                <td><?php echo htmlspecialchars($record['subject']); ?></td>
                <td><?php echo htmlspecialchars($record['date']); ?></td>
                <td><?php echo htmlspecialchars($record['attendance']); ?></td>
                <td><?php echo htmlspecialchars($record['quiz']); ?></td>
                <td><?php echo htmlspecialchars($record['assignment']); ?></td>
                <td><?php echo htmlspecialchars($record['exam']); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

            <?php else: ?>
                <p>No records found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
    // Automatically update the subject field when a student is selected
    document.querySelector('[name="student_id"]').addEventListener('change', function () {
        var selectedOption = this.options[this.selectedIndex];
        var subject = selectedOption.getAttribute('data-subject');
        document.getElementById('subject').value = subject;
    });
</script>

</body>
</html>

<?php
// Close database connection
$conn->close();
?>