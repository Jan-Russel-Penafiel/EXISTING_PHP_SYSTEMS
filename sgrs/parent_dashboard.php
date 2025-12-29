<?php
// Start session
session_start();

// Database connection details
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if parent is logged in
if (!isset($_SESSION['ParentID'])) {
    header("Location: parent_login.php"); // Redirect to login if not logged in
    exit();
}

// Renumber parents (optional)
$new_parent_num = 1; // Start renumbering from 1
$parentsQuery = "SELECT id FROM parents ORDER BY id"; // Get all parent IDs in ascending order
$parentsResult = $conn->query($parentsQuery);

if ($parentsResult->num_rows > 0) {
    while ($parent = $parentsResult->fetch_assoc()) {
        $old_parent_num = $parent['id'];
        
        // Update parent ID (renumber)
        $updateParentQuery = "UPDATE parents SET id = ? WHERE id = ?";
        $updateParentStmt = $conn->prepare($updateParentQuery);
        $updateParentStmt->bind_param("ii", $new_parent_num, $old_parent_num);
        $updateParentStmt->execute();
        
        $new_parent_num++; // Increment for the next parent
    }
    // Close the update statement for parents
    if (isset($updateParentStmt)) {
        $updateParentStmt->close();
    }
}

// Renumber students (optional)
$new_student_num = 1; // Start renumbering from 1
$studentsQuery = "SELECT id FROM students ORDER BY id"; // Get all student IDs in ascending order
$studentsResult = $conn->query($studentsQuery);

if ($studentsResult->num_rows > 0) {
    while ($student = $studentsResult->fetch_assoc()) {
        $old_student_num = $student['id'];
        
        // Update student ID (renumber)
        $updateStudentQuery = "UPDATE students SET id = ? WHERE id = ?";
        $updateStudentStmt = $conn->prepare($updateStudentQuery);
        $updateStudentStmt->bind_param("ii", $new_student_num, $old_student_num);
        $updateStudentStmt->execute();
        
        $new_student_num++; // Increment for the next student
    }
    // Close the update statement for students
    if (isset($updateStudentStmt)) {
        $updateStudentStmt->close();
    }
}

// Get parent ID from session
$parentId = $_SESSION['ParentID'];

// Fetch parent details from database
$parentQuery = "SELECT * FROM parents WHERE id = ?";
$stmt = $conn->prepare($parentQuery);
$stmt->bind_param("i", $parentId);
$stmt->execute();
$parentResult = $stmt->get_result();

if ($parentResult->num_rows > 0) {
    $parent = $parentResult->fetch_assoc();
} else {
    die("Parent not found.");
}

// Fetch student details based on parent_id
$studentQuery = "SELECT * FROM students WHERE id = ?"; // Correct relationship: parent_id in students table
$stmt = $conn->prepare($studentQuery);
$stmt->bind_param("i", $parentId);
$stmt->execute();
$studentResult = $stmt->get_result();

// Check if any student was found
if ($studentResult->num_rows > 0) {
    $student = $studentResult->fetch_assoc();
} else {
    die("No student found for this parent.");
}

// Close the connection
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Crimson Text', 'Garamond', serif;
            background: #f8f9fa;
            color: #2c3e50;
        }

        .sidebar {
            background: linear-gradient(180deg, #1a237e 0%, #283593 100%);
            width: 300px;
            height: 100vh;
            padding: 30px 0;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .sidebar h3 {
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.4rem;
            padding: 0 30px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            margin: 4px 0;
        }

        .sidebar a i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 35px;
        }

        .content {
            margin-left: 300px;
            padding: 40px;
            min-height: 100vh;
            background: #f8f9fa;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Parent/Student Info Styling */
        .info-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .info-section p {
            display: flex;
            align-items: center;
            margin: 12px 0;
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .info-section label {
            min-width: 180px;
            color: #666;
            font-size: 0.85rem;
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .sidebar {
                width: 260px;
            }
            
            .content {
                margin-left: 260px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 0;
            }
            
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="text-align: center;">Parent Menu</h3>
        <a href="parent_dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="grade1.php?id=<?php echo $student['id']; ?>"><i class="ri-user-line"></i> Student Info</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>

    <div class="content">
        <div class="dashboard-container">
            <h2>Welcome, <?php echo htmlspecialchars($parent['FirstName']); ?>!</h2>

            <div class="info-section">
                <h3>Parent Information</h3>
                <p><label>First Name:</label> <?php echo htmlspecialchars($parent['FirstName']); ?></p>
                <p><label>Last Name:</label> <?php echo htmlspecialchars($parent['LastName']); ?></p>
                <p><label>Email:</label> <?php echo htmlspecialchars($parent['Email']); ?></p>
                <p><label>Phone:</label> <?php echo htmlspecialchars($parent['Phone']); ?></p>
            </div>

            <div class="info-section">
                <h3>Student Information</h3>
                <p><label>Student Name:</label> <?php echo isset($student['FirstName'], $student['LastName']) ? htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']) : 'N/A'; ?></p>
                <p><label>Class:</label> <?php echo isset($student['Class']) ? htmlspecialchars($student['Class']) : 'N/A'; ?></p>
                <p><label>Subject:</label> <?php echo isset($student['Subject']) ? htmlspecialchars($student['Subject']) : 'N/A'; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
