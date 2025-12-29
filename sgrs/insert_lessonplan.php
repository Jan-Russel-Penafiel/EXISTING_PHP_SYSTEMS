<?php
session_start();

// Ensure the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle inserting a lesson plan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lesson_title = $_POST['lesson_title'];
    $lesson_date = $_POST['lesson_date'];
    $lesson_description = $_POST['lesson_description'];
    $teacher_id = $_SESSION['teacher_id'];

    // Upload file if any
    $file_path = '';
    if (!empty($_FILES['resources']['name'])) {
        $target_dir = "uploads/";
        $file_path = $target_dir . basename($_FILES['resources']['name']);
        move_uploaded_file($_FILES['resources']['tmp_name'], $file_path);
    }

    $stmt = $conn->prepare("INSERT INTO lesson_plans (lesson_title, lesson_date, lesson_description, resources, teacher_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $lesson_title, $lesson_date, $lesson_description, $file_path, $teacher_id);
    $stmt->execute();

    header("Location: lesson_plan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Lesson Plan</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600&family=Montserrat:wght@500;600&display=swap" rel="stylesheet">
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
        input[type="date"],
        textarea,
        input[type="file"] {
            width: 100%;
            border: 2px solid #e8eaf6;
            border-radius: 8px;
            padding: 14px 20px;
            font-family: 'Crimson Pro', serif;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: #fff;
            margin-bottom: 20px;
        }

        input:focus,
        textarea:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Submit Button Styling */
        button[type="submit"] {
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

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #3949ab, #1a237e);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 35, 126, 0.3);
        }

        /* File Input Styling */
        input[type="file"] {
            padding: 10px;
            background: #f8f9fa;
            cursor: pointer;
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

            input, textarea {
                padding: 12px 15px;
            }

            button[type="submit"] {
                padding: 14px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="content">
        <div class="dashboard-container">
            <h2>Create Lesson Plan</h2>
            <form action="insert_lessonplan.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="lesson_title">Lesson Title</label>
                    <input type="text" name="lesson_title" id="lesson_title" required>
                </div>

                <div class="form-group">
                    <label for="lesson_date">Lesson Date</label>
                    <input type="date" name="lesson_date" id="lesson_date" required>
                </div>

                <div class="form-group">
                    <label for="lesson_description">Lesson Description</label>
                    <textarea name="lesson_description" id="lesson_description" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="resources">Attach Resources</label>
                    <input type="file" name="resources" id="resources">
                </div>

                <button type="submit">Create Lesson Plan</button>
            </form>
        </div>
    </div>
</body>
</html>
