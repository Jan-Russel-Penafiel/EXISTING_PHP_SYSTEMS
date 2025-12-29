<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'e_event');
define('DB_USER', 'root');
define('DB_PASS', '0922');

// Database connection using try-catch
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Connection error: " . $e->getMessage());
}

// Function to check if attendance is already marked for today
function isAttendanceMarked($conn, $idnumber, $date) {
    $sql = "SELECT * FROM attendance WHERE idnumber = ? AND date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $idnumber, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result->num_rows > 0;
}

// Handle attendance submission
if (isset($_POST['mark_attendance']) && isset($_POST['idnumber']) && isset($_POST['status'])) {
    try {
        $idnumber = filter_var($_POST['idnumber'], FILTER_SANITIZE_STRING);
        $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
        $date = date("Y-m-d");

        if (!isAttendanceMarked($conn, $idnumber, $date)) {
            $stmt = $conn->prepare("INSERT INTO attendance (idnumber, status, date) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $idnumber, $status, $date);
            
            if (!$stmt->execute()) {
                throw new Exception("Error marking attendance: " . $stmt->error);
            }
            
            $_SESSION['success_message'] = "Attendance marked successfully for ID: " . $idnumber;
            $stmt->close();
        } else {
            $_SESSION['error_message'] = "Attendance already marked for today";
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    }
    
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch students with prepared statement
$students = [];
try {
    $stmt = $conn->prepare("SELECT idnumber, fullname, course, yr, section, department FROM student_acc");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    $_SESSION['error_message'] = "Error fetching students: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 { text-align: center; color: #333; }
        h2 { color: #333; margin-bottom: 20px; }
        .student-card {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .student-card h3 { margin: 0 0 10px; color: #333; }
        .student-card p { margin: 5px 0; }
        form { margin-top: 10px; }
        button {
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background-color: #0056b3; }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Attendance Management</h1>

    <?php
    // Display messages
    if (isset($_SESSION['success_message'])) {
        echo "<div class='message success'>" . htmlspecialchars($_SESSION['success_message']) . "</div>";
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo "<div class='message error'>" . htmlspecialchars($_SESSION['error_message']) . "</div>";
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="button-container">
        <a href="qr_scanner.php"><button type="button">Open QR Code Scanner</button></a>
    </div>

    <?php if (!empty($students)): ?>
        <h2>Attendance for Students</h2>
        <?php 
        $date = date("Y-m-d");
        foreach ($students as $student): 
            $idnumber = htmlspecialchars($student['idnumber']);
            $fullname = htmlspecialchars($student['fullname']);
            $course = htmlspecialchars($student['course']);
            $yr = htmlspecialchars($student['yr']);
            $section = htmlspecialchars($student['section']);
            $department = htmlspecialchars($student['department']);
        ?>
            <div class='student-card'>
                <h3><?php echo "$fullname ($idnumber)"; ?></h3>
                <p><strong>Course:</strong> <?php echo $course; ?></p>
                <p><strong>Year:</strong> <?php echo $yr; ?></p>
                <p><strong>Section:</strong> <?php echo $section; ?></p>
                <p><strong>Department:</strong> <?php echo $department; ?></p>

                <?php if (isAttendanceMarked($conn, $idnumber, $date)): ?>
                    <p><strong>Status:</strong> Attendance has already been marked for today.</p>
                <?php else: ?>
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <input type="hidden" name="idnumber" value="<?php echo $idnumber; ?>">
                        <label for="status-<?php echo $idnumber; ?>">Status:</label>
                        <select name="status" id="status-<?php echo $idnumber; ?>" required>
                            <option value="Present">Present</option>
                            <option value="Late">Late</option>
                        </select>
                        <button type="submit" name="mark_attendance">Mark Attendance</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No students found.</p>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.container');
    if (container) {
        container.scrollIntoView({ behavior: 'smooth', block: 'end' });
    }
});
</script>

</body>
</html>
<?php $conn->close(); ?>
