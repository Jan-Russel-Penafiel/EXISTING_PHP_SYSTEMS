<?php
// Database connection details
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

// Query to fetch all events
$sql = "SELECT event_name, date, time, venue FROM events";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event List</title>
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
    <h2>Upcoming Events</h2>
 <!-- Button to return to the dashboard -->
        <!-- Button to return to the dashboard -->
        <a href="event.php" class="btn">Add Event</a>
</div>

    <?php
    // Check if there are events in the database
    if ($result->num_rows > 0) {
        // Display events in a table
        echo "<table>";
        echo "<tr><th>Event Name</th><th>Date</th><th>Time</th><th>Venue</th></tr>";

        // Fetch each event from the result set
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['event_name']) . "</td>
                    <td>" . htmlspecialchars($row['date']) . "</td>
                    <td>" . htmlspecialchars($row['time']) . "</td>
                    <td>" . htmlspecialchars($row['venue']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        // If no events are found
        echo "<p>No events found.</p>";
    }

    // Close the connection
    $conn->close();
    ?>

   
</body>
</html>
