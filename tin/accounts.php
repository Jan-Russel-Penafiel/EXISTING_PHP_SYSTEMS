<?php
// Database configuration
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

// Add this after the connection code
if (isset($_POST['delete'])) {
    $num = $_POST['num'];
    $deleteQuery = "DELETE FROM student_acc WHERE idnumber = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("s", $num);
    $stmt->execute();
    $stmt->close();
    header("Location: accounts.php");
    exit();
}

if (isset($_POST['update'])) {
    $num = $_POST['num'];
    $fullname = $_POST['fullname'];
    $gmail = $_POST['gmail'];
    $password = $_POST['password'];
    
    $updateQuery = "UPDATE student_acc SET fullname = ?, gmail = ?, password = ? WHERE idnumber = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ssss", $fullname, $gmail, $password, $num);
    $stmt->execute();
    $stmt->close();
    header("Location: accounts.php");
    exit();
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

        .edit-btn, .save-btn, .delete-btn {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }

        .save-btn {
            background-color: #2196F3;
            color: white;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .edit-btn:hover, .save-btn:hover, .delete-btn:hover {
            opacity: 0.8;
        }

        .edit-input {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 90%;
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['idnumber']); ?></td>
                            <td>
                                <span class="display-text"><?php echo htmlspecialchars($student['fullname']); ?></span>
                                <input type="text" class="edit-input" value="<?php echo htmlspecialchars($student['fullname']); ?>" style="display: none;">
                            </td>
                            <td>
                                <span class="display-text"><?php echo htmlspecialchars($student['gmail']); ?></span>
                                <input type="text" class="edit-input" value="<?php echo htmlspecialchars($student['gmail']); ?>" style="display: none;">
                            </td>
                            <td>
                                <span class="display-text"><?php echo htmlspecialchars($student['password']); ?></span>
                                <input type="text" class="edit-input" value="<?php echo htmlspecialchars($student['password']); ?>" style="display: none;">
                            </td>
                            <td>
                                <button class="edit-btn" onclick="toggleEdit(this)">Edit</button>
                                <button class="save-btn" onclick="saveChanges(this, '<?php echo $student['idnumber']; ?>')" style="display: none;">Save</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="num" value="<?php echo $student['idnumber']; ?>">
                                    <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>

    <!-- Add this JavaScript before the closing body tag -->
    <script>
    function toggleEdit(btn) {
        const row = btn.closest('tr');
        const displayTexts = row.querySelectorAll('.display-text');
        const editInputs = row.querySelectorAll('.edit-input');
        const editBtn = row.querySelector('.edit-btn');
        const saveBtn = row.querySelector('.save-btn');

        displayTexts.forEach(text => text.style.display = 'none');
        editInputs.forEach(input => input.style.display = 'inline-block');
        editBtn.style.display = 'none';
        saveBtn.style.display = 'inline-block';
    }

    function saveChanges(btn, num) {
        const row = btn.closest('tr');
        const inputs = row.querySelectorAll('.edit-input');
        const fullname = inputs[0].value;
        const gmail = inputs[1].value;
        const password = inputs[2].value;

        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="num" value="${num}">
            <input type="hidden" name="fullname" value="${fullname}">
            <input type="hidden" name="gmail" value="${gmail}">
            <input type="hidden" name="password" value="${password}">
            <input type="hidden" name="update" value="1">
        `;
        document.body.appendChild(form);
        form.submit();
    }
    </script>
</body>
</html>
