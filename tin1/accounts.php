<?php
// Database configuration
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "";   // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch relevant data for students from the database
$query = "SELECT idnumber, fullname, gmail, password FROM student_acc"; // Select specific fields
$result = $conn->query($query);

// Check if any students are found
if ($result->num_rows > 0) {
    $students = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $students = [];
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"> <!-- Google Font -->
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
        <h2>Registered Students</h2>
        <div class="back-btn">
    </div>
        <?php if (empty($students)) { ?>
            <p class="no-students">No registered students found.</p>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Number</th>
                        <th>Full Name</th>
                        <th>Gmail</th>
                        <th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['idnumber']); ?></td>
                            <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($student['gmail']); ?></td>
                            <td><?php echo htmlspecialchars($student['password']); ?></td> <!-- Display password in plain text -->
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
 
</body>
</html>
