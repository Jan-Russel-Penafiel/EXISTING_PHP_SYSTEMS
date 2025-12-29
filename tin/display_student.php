<?php
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";  // Change this to your database username
$password = "0922";  // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add this after the database connection code
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $delete_sql = "DELETE FROM student_acc WHERE Num = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: display_student.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $idnumber = $_POST['idnumber'];
    $fullname = $_POST['fullname'];
    $gmail = $_POST['gmail'];
    $course = $_POST['course'];
    $yr = $_POST['yr'];
    $section = $_POST['section'];
    $department = $_POST['department'];

    // Use prepared statement to prevent SQL injection
    $update_sql = "UPDATE student_acc SET 
                   idnumber = ?, 
                   fullname = ?, 
                   gmail = ?, 
                   course = ?, 
                   yr = ?, 
                   section = ?, 
                   department = ? 
                   WHERE Num = ?";
                   
    $stmt = $conn->prepare($update_sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("sssssssi", $idnumber, $fullname, $gmail, $course, $yr, $section, $department, $id);
    
    if ($stmt->execute()) {
        header("Location: display_student.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch registered students from the database
$sql = "SELECT Num, idnumber, fullname, course, yr, section, department, gmail FROM student_acc";
$result = $conn->query($sql);

// Check if the query was successful
if (!$result) {
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        <h2>Registered Students</h2>

        <div class="stats-cards">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $result->num_rows; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-graduation-cap"></i>
                <h3><?php 
                    $query = "SELECT COUNT(DISTINCT department) as dept_count FROM student_acc";
                    $dept_result = $conn->query($query);
                    echo $dept_result->fetch_assoc()['dept_count'];
                ?></h3>
                <p>Departments</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3><?php 
                    $query = "SELECT COUNT(DISTINCT course) as course_count FROM student_acc";
                    $course_result = $conn->query($query);
                    echo $course_result->fetch_assoc()['course_count'];
                ?></h3>
                <p>Courses</p>
            </div>
        </div>

        <div class="table-controls">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search students...">
            </div>
            <div class="filter-controls">
                <select>
                    <option value="">All Departments</option>
                    <!-- Add department options dynamically -->
                </select>
                <select>
                    <option value="">All Years</option>
                    <!-- Add year options dynamically -->
                </select>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Num</th> <!-- Renumbered column -->
                    <th>ID Number</th>
                    <th>Full Name</th>
                    <th>Gmail</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Section</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $count = 1; // Initialize a counter for the renumbered column
                    // Output data for each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $count++ . "</td>
                                <td>" . htmlspecialchars($row['idnumber']) . "</td>
                                <td>" . htmlspecialchars($row['fullname']) . "</td>
                                <td>" . htmlspecialchars($row['gmail']) . "</td>
                                <td>" . htmlspecialchars($row['course']) . "</td>
                                <td>" . htmlspecialchars($row['yr']) . "</td>
                                <td>" . htmlspecialchars($row['section']) . "</td>
                                <td>" . htmlspecialchars($row['department']) . "</td>
                                <td>
                                    <button onclick='openEditModal(" . json_encode($row) . ")' class='edit-btn'>Edit</button>
                                    <form method='POST' style='display: inline;' onsubmit='return confirm(\"Are you sure you want to delete this student?\");'>
                                        <input type='hidden' name='id' value='" . $row['Num'] . "'>
                                        <button type='submit' name='delete' class='delete-btn'>Delete</button>
                                    </form>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No students found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Button to return to the dashboard -->
     
    </div>

    <script>
        // Add simple search functionality
        document.querySelector('.search-box input').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Add to your existing script
        function openEditModal(data) {
            // Get the modal
            const modal = document.getElementById("editModal");
            
            // Populate the form fields
            document.getElementById("edit-id").value = data.Num;
            document.getElementById("edit-idnumber").value = data.idnumber;
            document.getElementById("edit-fullname").value = data.fullname;
            document.getElementById("edit-gmail").value = data.gmail;
            document.getElementById("edit-course").value = data.course;
            document.getElementById("edit-yr").value = data.yr;
            document.getElementById("edit-section").value = data.section;
            document.getElementById("edit-department").value = data.department;
            
            // Show the modal
            modal.style.display = "block";
        }

        // Make sure this runs after the DOM is fully loaded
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
    </script>

    <!-- Add the modal HTML -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Student</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit-id">
                <div class="form-group">
                    <label>ID Number:</label>
                    <input type="text" name="idnumber" id="edit-idnumber" required>
                </div>
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="fullname" id="edit-fullname" required>
                </div>
                <div class="form-group">
                    <label>Gmail:</label>
                    <input type="email" name="gmail" id="edit-gmail" required>
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <input type="text" name="course" id="edit-course" required>
                </div>
                <div class="form-group">
                    <label>Year:</label>
                    <input type="text" name="yr" id="edit-yr" required>
                </div>
                <div class="form-group">
                    <label>Section:</label>
                    <input type="text" name="section" id="edit-section" required>
                </div>
                <div class="form-group">
                    <label>Department:</label>
                    <input type="text" name="department" id="edit-department" required>
                </div>
                <button type="submit" name="update">Update</button>
            </form>
        </div>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
