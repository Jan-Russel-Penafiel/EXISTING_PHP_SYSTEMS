<?php
// File: display_student.php

session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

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

// Fetch teacher's information
$teacher_id = $_SESSION['teacher_id'];
$teacherClass = '';
$teacherSubject = '';
$teacherSemester = '';

$stmt = $conn->prepare("SELECT Class, Subject, Semester FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$stmt->bind_result($teacherClass, $teacherSubject, $teacherSemester);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentFirstName = $_POST['StudentFirstName'];
    $studentLastName = $_POST['StudentLastName'];
    $studentEmail = $_POST['StudentEmail']; // New field for Gmail account
    $studentClass = $teacherClass; // Automatically set based on the teacher
    $studentSubject = $teacherSubject; // Automatically set based on the teacher
    $studentSemester = $teacherSemester; // Automatically set based on the teacher

    // Insert student into the database including the Gmail account
    $stmt = $conn->prepare("INSERT INTO students (FirstName, LastName, Email, Class, Subject, Semester) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $studentFirstName, $studentLastName, $studentEmail, $studentClass, $studentSubject, $studentSemester);

    if ($stmt->execute()) {
        $message = "Student added successfully!";
    } else {
        $message = "Error adding student: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch students from the database
$students = [];
$result = $conn->query("SELECT * FROM students");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600&family=Montserrat:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* General Reset */
        body, h1, h2, h3, p, ul, ol, form, input, textarea, button {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styling */
        body {
            font-family: 'Crimson Pro', serif;
            background: linear-gradient(135deg, #1a237e, #283593);
            background-image: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Cpath d="M0 0h20L0 20z"/%3E%3C/g%3E%3C/svg%3E'),
                linear-gradient(135deg, #1a237e, #283593);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Container Styling */
        .content {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2),
                        0 0 0 1px rgba(255, 215, 0, 0.1);
            max-width: 600px;
            width: 100%;
            position: relative;
            border: 1px solid rgba(197, 165, 114, 0.2);
        }

        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, #c5a572, #ffd700);
            border-radius: 12px 12px 0 0;
        }

        /* Header Styling */
        h2 {
            color: #1a237e;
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
            content: '✦';
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            color: #c5a572;
            font-size: 24px;
        }

        /* Form Group Styling */
        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        .form-group label {
            color: #1a237e;
            font-weight: 600;
            font-size: 1.1rem;
            font-family: 'Montserrat', sans-serif;
            display: block;
            margin-bottom: 8px;
            position: relative;
            padding-left: 5px;
        }

        .form-group input {
            width: 100%;
            border: 2px solid #e8eaf6;
            border-radius: 8px;
            padding: 14px 20px;
            font-family: 'Crimson Pro', serif;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-group input:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
            outline: none;
        }

        .form-group input.readonly-input {
            background: #f8f9fa;
            border-color: #e8eaf6;
            color: #3949ab;
            cursor: not-allowed;
        }

        /* Submit Button Styling */
        input[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #1a237e, #3949ab);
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
            position: relative;
            overflow: hidden;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #3949ab, #1a237e);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 35, 126, 0.3);
        }

        input[type="submit"]::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                rgba(255, 255, 255, 0.2),
                rgba(255, 255, 255, 0)
            );
            transform: rotate(45deg);
            transition: 0.5s;
        }

        input[type="submit"]:hover::after {
            left: 100%;
        }

        /* Message Styling */
        .message {
            background: linear-gradient(135deg, #1a237e, #3949ab);
            color: white;
            padding: 16px 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(26, 35, 126, 0.2);
            animation: slideDown 0.5s ease-out;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .message::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            animation: shine 2s infinite;
        }

        @keyframes shine {
            to {
                left: 100%;
            }
        }

        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .content {
                padding: 30px 25px;
                margin: 15px;
            }

            h2 {
                font-size: 28px;
            }

            .form-group input {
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
        <div class="dashboard-container">
            <h2>Add New Student</h2>

            <?php if (isset($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" action="" style="max-width: 600px; margin: 0 auto;">
                <div class="form-group">
                    <label for="StudentFirstName">First Name:</label>
                    <input type="text" id="StudentFirstName" name="StudentFirstName" required>
                </div>

                <div class="form-group">
                    <label for="StudentLastName">Last Name:</label>
                    <input type="text" id="StudentLastName" name="StudentLastName" required>
                </div>

                <div class="form-group">
                    <label for="StudentEmail">Gmail Account:</label>
                    <input type="email" id="StudentEmail" name="StudentEmail" required>
                </div>

                <div class="form-group">
                    <label for="StudentClass">Class:</label>
                    <input type="text" id="StudentClass" name="StudentClass" 
                           value="<?php echo htmlspecialchars($teacherClass); ?>" 
                           readonly class="readonly-input">
                </div>

                <div class="form-group">
                    <label for="StudentSubject">Subject:</label>
                    <input type="text" id="StudentSubject" name="StudentSubject" 
                           value="<?php echo htmlspecialchars($teacherSubject); ?>" 
                           readonly class="readonly-input">
                </div>

                <div class="form-group">
                    <label for="StudentSemester">Semester:</label>
                    <input type="text" id="StudentSemester" name="StudentSemester" 
                           value="<?php echo htmlspecialchars($teacherSemester); ?>" 
                           readonly class="readonly-input">
                </div>

                <input type="submit" value="Add Student">
            </form>
        </div>
    </div>
</body>
</html>
