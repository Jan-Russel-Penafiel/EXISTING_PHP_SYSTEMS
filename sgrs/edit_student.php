<?php
// Include the database connection file
// Database connection
$servername = "localhost";  // replace with your server name
$username = "root";         // replace with your database username
$password = "0922";             // replace with your database password
$dbname = "sgrs";      // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the student ID is set in the URL
if (isset($_GET['id'])) {
    $studentId = $_GET['id'];

    // Fetch student information from the database
    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        echo "Student not found.";
        exit();
    }
} else {
    echo "Invalid student ID.";
    exit();
}

// Handle form submission for updating student information
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $email = $_POST['Email'];
    $class = $_POST['Class'];
    $subject = $_POST['Subject'];
    $semester = $_POST['Semester'];

    // Update student details in the database
    $updateSql = "UPDATE students SET FirstName = ?, LastName = ?, Email = ?, Class = ?, Subject = ?, Semester = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ssssssi", $firstName, $lastName, $email, $class, $subject, $semester, $studentId);

    if ($updateStmt->execute()) {
        header("Location: display_student.php?msg=Student updated successfully");
        exit();
    } else {
        echo "Error updating student: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600&family=Montserrat:wght@500;600&display=swap" rel="stylesheet">
    <style>
        /* General Reset */
        body, h1, h2, h3, p, form, input {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styling */
        body {
            font-family: 'Crimson Pro', serif;
            background: linear-gradient(135deg, #1a1f3c, #2c3e50);
            background-image: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Cpath d="M0 0h20L0 20z"/%3E%3C/g%3E%3C/svg%3E'),
                linear-gradient(135deg, #1a1f3c, #2c3e50);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Container Styling */
        form {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3),
                        0 0 0 1px rgba(128, 0, 32, 0.1);
            max-width: 600px;
            width: 100%;
            position: relative;
            border: 1px solid rgba(128, 0, 32, 0.2);
        }

        form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, #800020, #b22222);
            border-radius: 12px 12px 0 0;
        }

        /* Header Styling */
        h2 {
            color: #1a1f3c;
            margin-bottom: 35px;
            font-size: 38px;
            font-weight: 600;
            text-align: center;
            position: relative;
            padding-bottom: 20px;
            font-family: 'Crimson Pro', serif;
            letter-spacing: 0.5px;
        }

        h2::before {
            content: '🎓';
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 24px;
        }

        /* Form Elements */
        label {
            color: #1a237e;
            font-weight: 600;
            font-size: 1.1rem;
            font-family: 'Montserrat', sans-serif;
            display: block;
            margin-bottom: 8px;
            padding-left: 5px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            border: 2px solid #e8eaf6;
            border-radius: 8px;
            padding: 14px 20px;
            font-family: 'Crimson Pro', serif;
            font-size: 1.1rem;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #800020, #b22222);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: 600;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 25px;
            box-shadow: 0 4px 15px rgba(26, 35, 126, 0.2);
            font-family: 'Montserrat', sans-serif;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #b22222, #800020);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 35, 126, 0.3);
        }

        /* Back Link Styling */
        .back-link {
            display: block;
            text-align: center;
            color: #fff;
            text-decoration: none;
            margin-top: 20px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #ffd700;
            text-decoration: none;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            form {
                padding: 30px 25px;
                margin: 15px;
            }

            h2 {
                font-size: 28px;
            }

            input[type="text"],
            input[type="email"] {
                padding: 12px 15px;
            }

            input[type="submit"] {
                padding: 14px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="content">
        <form method="POST" action="edit_student.php?id=<?php echo $student['id']; ?>">
            <h2>Edit Student Information</h2>
            
            <label for="FirstName">First Name:</label>
            <input type="text" name="FirstName" value="<?php echo htmlspecialchars($student['FirstName']); ?>" required>

            <label for="LastName">Last Name:</label>
            <input type="text" name="LastName" value="<?php echo htmlspecialchars($student['LastName']); ?>" required>

            <label for="Email">Gmail Account:</label>
            <input type="email" name="Email" value="<?php echo htmlspecialchars($student['Email']); ?>" required>

            <label for="Class">Class:</label>
            <input type="text" name="Class" value="<?php echo htmlspecialchars($student['Class']); ?>" required>

            <label for="Subject">Subject:</label>
            <input type="text" name="Subject" value="<?php echo htmlspecialchars($student['Subject']); ?>" required>

            <label for="Semester">Semester:</label>
            <input type="text" name="Semester" value="<?php echo htmlspecialchars($student['Semester']); ?>" required>

            <input type="submit" value="Update Student">
        </form>
        <a href="display_student.php" class="back-link">Back to Student List</a>
    </div>
</body>
</html>
