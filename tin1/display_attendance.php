<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: black;
            color: white;
            text-align: center;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            border-bottom: 1px solid #fff;
        }
        .navbar .logo {
            display: flex;
            align-items: center;
        }
        .navbar .logo i {
            font-size: 24px;
            margin-right: 10px;
        }
        .navbar .menu {
            display: flex;
            align-items: center;
        }
        .navbar .menu a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-size: 14px;
        }
        .navbar .menu a.active {
            background-color: #e6007e;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .content {
            padding: 50px 20px;
        }
        .content h1 {
            font-size: 36px;
            margin: 20px 0;
        }
        .container {
            width: 80%;
            max-width: 1000px;
            margin: 0 auto;
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.2);
            margin-top: 50px;
        }
        ul {
            list-style-type: none;
            padding: 0;
            margin: 20px 0;
            text-align: center;
        }
        li {
            margin: 15px 0;
        }
        a {
            text-decoration: none;
            color: #ff00ff;
            font-size: 1.2em;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: #ff00ff;
            color: #fff;
        }
        .logout-link {
            text-align: center;
            font-size: 1.2em;
            margin-top: 30px;
        }
        .logout-link a {
            color: #FF0000;
            text-decoration: none;
            font-weight: bold;
        }
        .logout-link a:hover {
            color: #fff;
            background-color: #FF0000;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: url('https://placehold.co/1920x1080') no-repeat center center/cover;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-circle"></i>
            <span>SCREENING</span>
        </div>
        <div class="menu">
            <a href="admin_dashboard.php" class="active">HOME</a>
            <a href="display_student.php">PROFILE</a>
            <a href="display_screening.php">SCREENING SCHEDULE</a>
            <a href="display_event.php">EVENT</a>
            <a href="display_attendance.php">ATTENDANCE</a>
            <a href="accounts.php">ACCOUNTS</a>
            <a href="admin_dashboard.php?logout=true">LOGOUT</a>
        </div>
    </div>

<div class="container">
    <h2>Select Attendance Date</h2>
    <form method="post" action="">
        <label for="date">Choose Date: </label>
        <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
        <button type="submit">Show Attendance</button>
    </form>

    <div class="print-btn">
        <button onclick="window.print()">Print Attendance</button>
    </div>

    <div class="back-btn">
    <a href="qr_scanner.php">QR CODE SCANNER</a>
    </div>
</div>

    <?php
    // Database connection
    $host = "localhost";
    $dbname = "e_event";
    $username = "root";
    $password = "";
    
    $conn = new mysqli($host, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if a date has been selected
    $date = isset($_POST['date']) ? $_POST['date'] : date("Y-m-d");

    // Retrieve attendance data from the database for the selected date
    $sql = "SELECT a.idnumber, a.status, s.fullname, s.course, s.yr, s.section, s.department 
            FROM attendance a 
            JOIN student_acc s ON a.idnumber = s.idnumber 
            WHERE a.date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();

    // Display the attendance records
    if ($result->num_rows > 0) {
        echo "<h3>Attendance for Date: " . htmlspecialchars($date) . "</h3>";

        // Display attendance by status (Present, Absent, Late)
        $statuses = ['Present', 'Late', 'Absent'];
        foreach ($statuses as $status) {
            echo "<h3>" . htmlspecialchars($status) . "</h3>";
            echo "<table>";
            echo "<tr><th>#</th><th>ID Number</th><th>Full Name</th><th>Course</th><th>Year</th><th>Section</th><th>Department</th></tr>";

            $result->data_seek(0);  // Reset the result pointer to the beginning
            $counter = 1; // Start row numbering from 1 for each status category
            $found = false; // Flag to check if any record is found for the status
            while ($row = $result->fetch_assoc()) {
                if ($row['status'] == $status) {
                    echo "<tr>";
                    echo "<td>" . $counter . "</td>";
                    echo "<td>" . htmlspecialchars($row['idnumber']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['course']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['yr']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['section']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                    echo "</tr>";
                    $counter++; // Increment the counter for each row
                    $found = true;
                }
            }

            echo "</table><br>";
            if (!$found) {
                echo "<p class='message'>No records found for " . htmlspecialchars($status) . " status.</p><br>";
            }
        }

    } else {
        echo "<p>No attendance records found for the selected date (" . htmlspecialchars($date) . ").</p>";
    }

    // Close the database connection
    $stmt->close();
    $conn->close();
    ?>

<script>
    // JavaScript function to print the page
    function printPage() {
        window.print();
    }
</script>

</body>
</html>
