<?php
// Database connection
$host = "localhost";
$dbname = "e_event";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to check if attendance is already marked for today
function isAttendanceMarked($conn, $idnumber, $date) {
    $sql = "SELECT * FROM attendance WHERE idnumber = ? AND date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $idnumber, $date);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

// Mark attendance if the request is received
if (isset($_POST['mark_attendance'])) {
    $idnumber = $_POST['idnumber'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    // Insert or update attendance record
    $stmt = $conn->prepare("INSERT INTO attendance (idnumber, status, date) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = ?");
    $stmt->bind_param("ssss", $idnumber, $status, $date, $status);

    if ($stmt->execute()) {
        echo "<p>Attendance marked for ID Number: " . htmlspecialchars($idnumber) . "</p>";
    } else {
        echo "<p>Error: " . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
}

// Retrieve all students' information from the database
$sql = "SELECT idnumber, fullname, course, yr, section, department FROM student_acc";
$result = $conn->query($sql);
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
    </style>
</head>
<body>

<div class="container">
    <h1>Attendance Management</h1>

    <!-- QR Code Scanner button -->
    <div class="button-container">
        <a href="qr_scanner.php"><button>Open QR Code Scanner</button></a>
    </div>
    <?php
    if ($result->num_rows > 0) {
        echo "<h2>Attendance for Students</h2>";
        $date = date("Y-m-d");

        while ($row = $result->fetch_assoc()) {
            $idnumber = htmlspecialchars($row['idnumber']);
            $fullname = htmlspecialchars($row['fullname']);
            $course = htmlspecialchars($row['course']);
            $yr = htmlspecialchars($row['yr']);
            $section = htmlspecialchars($row['section']);
            $department = htmlspecialchars($row['department']);

            echo "<div class='student-card'>";
            echo "<h3>$fullname ($idnumber)</h3>";
            echo "<p><strong>Course:</strong> $course</p>";
            echo "<p><strong>Year:</strong> $yr</p>";
            echo "<p><strong>Section:</strong> $section</p>";
            echo "<p><strong>Department:</strong> $department</p>";

            // Check if attendance has already been marked for today
            if (isAttendanceMarked($conn, $idnumber, $date)) {
                echo "<p><strong>Status:</strong> Attendance has already been marked for today.</p>";
            } else {
                // Form to mark attendance
                echo "<form method='post' action='attendance.php'>";
                echo "<input type='hidden' name='idnumber' value='$idnumber'>";
                echo "<label for='status'>Status:</label>";
                echo "<select name='status' id='status' required>";
                echo "<option value='Present'>Present</option>";
                echo "<option value='Late'>Late</option>";
                echo "</select>";
                echo "<button type='submit' name='mark_attendance'>Mark Attendance</button>";
                echo "</form>";
            }

            echo "</div>";
        }
    } else {
        echo "<p>No students found.</p>";
    }

    $conn->close();
    ?>
</div>
<script>
// Auto-scroll to the bottom of the page smoothly
window.onload = function() {
    // Find the last element (container or student card) in the container
    const container = document.querySelector('.container');
    container.scrollIntoView({ behavior: 'smooth', block: 'end' });
};
</script>

</body>
</html>
