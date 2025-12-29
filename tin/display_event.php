<?php
// Database connection details
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "0922";   // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add this after your database connection code
if (isset($_POST['delete'])) {
    $num = $_POST['num'];
    $delete_sql = "DELETE FROM events WHERE num = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $num);
    if ($stmt->execute()) {
        header("Location: display_event.php");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_POST['update'])) {
    $num = $_POST['num'];
    $event_name = $_POST['event_name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];

    $update_sql = "UPDATE events SET event_name = ?, date = ?, time = ?, venue = ? WHERE num = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $event_name, $date, $time, $venue, $num);
    
    if ($stmt->execute()) {
        header("Location: display_event.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// Update your existing query to include the id
$sql = "SELECT num as id, event_name, date, time, venue FROM events";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event List</title>
    <style>
        :root {
            --primary-color: #003366;    /* Deep navy blue - matching dashboard */
            --accent-color: #CC0000;     /* School red */
            --secondary-color: #006633;  /* Forest green */
            --text-color: #333333;
            --bg-color: #F5F5F5;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        .navbar {
            background: var(--gradient);
            padding: 15px 40px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            color: var(--white);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .navbar .menu a:hover,
        .navbar .menu a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        .content {
            padding: 50px 20px;
        }
        .content h1 {
            font-size: 36px;
            margin: 20px 0;
        }
        .container {
            position: relative;
            width: 90%;
            max-width: 1200px;
            margin: 120px auto 50px;
            background-color: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
            border-radius: 20px 20px 0 0;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin: 10px 0;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .table-controls {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px;
            border: 2px solid #eee;
            border-radius: 30px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
            outline: none;
        }

        .filter-controls select {
            padding: 10px 20px;
            border: 2px solid #eee;
            border-radius: 10px;
            margin-left: 10px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-controls select:focus {
            border-color: var(--accent-color);
            outline: none;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        th {
            background: var(--primary-color);
            border-bottom: 3px solid var(--accent-color);
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: rgba(0, 51, 102, 0.05);  /* Light navy blue */
        }

        /* Add animation for table rows */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        tbody tr {
            animation: fadeIn 0.3s ease forwards;
            opacity: 0;
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.2s; }
        tbody tr:nth-child(3) { animation-delay: 0.3s; }
        /* ... and so on */

        /* Responsive improvements */
        @media (max-width: 1024px) {
            .container {
                width: 95%;
                padding: 20px;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .stats-cards {
                grid-template-columns: 1fr;
            }

            .table-controls {
                flex-direction: column;
                gap: 15px;
            }

            .filter-controls select {
                width: 100%;
                margin: 5px 0;
            }
        }

        .edit-btn, .delete-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 2px;
        }

        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 0% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            position: relative;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-top: -10px;
        }

        .close:hover {
            color: #000;
            text-decoration: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        echo "<tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
                <th>Actions</th>
              </tr>";

        // Fetch each event from the result set
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['event_name']) . "</td>
                    <td>" . htmlspecialchars($row['date']) . "</td>
                    <td>" . htmlspecialchars($row['time']) . "</td>
                    <td>" . htmlspecialchars($row['venue']) . "</td>
                    <td>
                        <button onclick='openEditModal(" . $row['id'] . ", \"" . 
                            addslashes($row['event_name']) . "\", \"" . 
                            $row['date'] . "\", \"" . 
                            $row['time'] . "\", \"" . 
                            addslashes($row['venue']) . "\")' class='edit-btn'>Edit</button>
                        <form method='POST' style='display: inline;' onsubmit='return confirm(\"Are you sure you want to delete this event?\");'>
                            <input type='hidden' name='num' value='" . $row['id'] . "'>
                            <button type='submit' name='delete' class='delete-btn'>Delete</button>
                        </form>
                    </td>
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

    <!-- Add the modal HTML -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Event</h2>
            <form method="POST">
                <input type="hidden" name="num" id="edit-num">
                <div class="form-group">
                    <label>Event Name:</label>
                    <input type="text" name="event_name" id="edit-event_name" required>
                </div>
                <div class="form-group">
                    <label>Date:</label>
                    <input type="date" name="date" id="edit-date" required>
                </div>
                <div class="form-group">
                    <label>Time:</label>
                    <input type="time" name="time" id="edit-time" required>
                </div>
                <div class="form-group">
                    <label>Venue:</label>
                    <input type="text" name="venue" id="edit-venue" required>
                </div>
                <button type="submit" name="update">Update</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Close modal when clicking the X
            document.querySelector(".close").onclick = function() {
                document.getElementById("editModal").style.display = "none";
            }

            // Close modal when clicking outside
            window.onclick = function(event) {
                const modal = document.getElementById("editModal");
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }
        });

        function openEditModal(id, eventName, date, time, venue) {
            const modal = document.getElementById("editModal");
            
            // Populate the form fields
            document.getElementById("edit-num").value = id;
            document.getElementById("edit-event_name").value = eventName;
            document.getElementById("edit-date").value = date;
            document.getElementById("edit-time").value = time;
            document.getElementById("edit-venue").value = venue;
            
            // Show the modal
            modal.style.display = "block";
        }
    </script>
</body>
</html>
