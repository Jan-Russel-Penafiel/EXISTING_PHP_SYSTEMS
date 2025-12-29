<?php
// Database connection variables
$host = "localhost";  
$dbname = "e_event";  
$username = "root";  
$password = "0922";  

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Delete Operation
if (isset($_POST['delete'])) {
    $Num = $_POST['Num'];
    $delete_sql = "DELETE FROM screening WHERE Num = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $Num);
    if ($stmt->execute()) {
        header("Location: display_screening.php");
        exit();
    }
}

// Handle Update Operation
if (isset($_POST['update'])) {
    $Num = $_POST['Num'];
    $screening = $_POST['screening'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];
    
    $update_sql = "UPDATE screening SET screening=?, date=?, time=?, venue=? WHERE Num=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $screening, $date, $time, $venue, $Num);
    if ($stmt->execute()) {
        header("Location: display_screening.php");
        exit();
    }
}

// Query to get the screening data
$sql = "SELECT * FROM screening"; 
$result = $conn->query($sql);

// Check if the query was successful
if (!$result) {
    die("Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screening Schedule</title>
  
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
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

        /* Add to your existing style section */
        .modal {
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .modal form div {
            margin: 10px 0;
        }

        .modal form input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 5px;
        }

        button[name="delete"] {
            background-color: var(--accent-color);
        }

        button:hover {
            opacity: 0.8;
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

    <div class="header">
        <h1>THIS MONTH <span>SCREENING</span></h1>
    </div>
    <a href="insert_screening.php">ADD SCREENING</a> <!-- New button added here -->

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Num</th>
                    <th>Screening</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Venue</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $count++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['screening']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['time']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['venue']) . "</td>";
                        echo "<td>
                                <button onclick='openEditModal({$row['Num']}, \"{$row['screening']}\", \"{$row['date']}\", \"{$row['time']}\", \"{$row['venue']}\")'>Edit</button>
                                <form method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this screening?\");'>
                                    <input type='hidden' name='Num' value='{$row['Num']}'>
                                    <button type='submit' name='delete'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No screenings found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Screening</h2>
            <form method="POST">
                <input type="hidden" id="edit_id" name="Num">
                <div>
                    <label>Screening:</label>
                    <input type="text" id="edit_screening" name="screening" required>
                </div>
                <div>
                    <label>Date:</label>
                    <input type="date" id="edit_date" name="date" required>
                </div>
                <div>
                    <label>Time:</label>
                    <input type="time" id="edit_time" name="time" required>
                </div>
                <div>
                    <label>Venue:</label>
                    <input type="text" id="edit_venue" name="venue" required>
                </div>
                <button type="submit" name="update">Update</button>
            </form>
        </div>
    </div>

    <script>
    function openEditModal(id, screening, date, time, venue) {
        document.getElementById('editModal').style.display = 'block';
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_screening').value = screening;
        document.getElementById('edit_date').value = date;
        document.getElementById('edit_time').value = time;
        document.getElementById('edit_venue').value = venue;
    }

    // Close modal when clicking the X
    document.querySelector('.close').onclick = function() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('editModal')) {
            document.getElementById('editModal').style.display = 'none';
        }
    }
    </script>
</body>
</html>

<?php
$conn->close();
?>
