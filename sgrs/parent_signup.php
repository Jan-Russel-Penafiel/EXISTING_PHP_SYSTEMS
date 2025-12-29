<?php
// File: parent_signup.php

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

// Fetch existing students for the dropdown
$students = [];
$studentQuery = "SELECT id, FirstName, LastName FROM students";
$result = $conn->query($studentQuery);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the input values for parent
    $parentFirstName = $_POST['ParentFirstName'];
    $parentLastName = $_POST['ParentLastName'];
    $parentEmail = $_POST['ParentEmail'];
    $parentPhone = $_POST['ParentPhone'];
    $parentPassword = $_POST['ParentPassword']; // Use plain text password (no hashing)

    // Get the selected student ID
    $studentId = $_POST['StudentId'];

    // Insert parent information into the parents table
    $stmt = $conn->prepare("INSERT INTO parents (FirstName, LastName, Email, Phone, Password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $parentFirstName, $parentLastName, $parentEmail, $parentPhone, $parentPassword);

 // After successful signup, start the session and set the session variable
if ($stmt->execute()) {
    // Set session variable after parent signup
    $_SESSION['ParentID'] = $conn->insert_id;  // Assuming the parent ID is auto-incremented
    $message = "Parent account linked to student successfully!";
    header("Location: parent_login.php"); // Redirect to parent dashboard
    exit();
}

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600;700&family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #283593;
            --accent-color: #c5a572;
            --text-color: #2c3e50;
            --light-bg: rgba(255, 255, 255, 0.97);
            --border-radius: 12px;
            --box-shadow: 0 20px 30px rgba(0, 0, 0, 0.3);
        }

        body {
            font-family: 'Crimson Text', serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            color: var(--text-color);
        }

        .page-header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            padding: 40px 20px;
            position: relative;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 3px;
            background: var(--accent-color);
        }

        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.2em;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            letter-spacing: 2px;
        }

        .page-header .motto {
            font-style: italic;
            font-size: 1.3em;
            margin: 15px 0;
            opacity: 0.9;
            font-family: 'Crimson Text', serif;
        }

        .academic-icons {
            position: absolute;
            width: 100%;
            top: 0;
            left: 0;
            height: 100%;
            pointer-events: none;
            opacity: 0.1;
            overflow: hidden;
        }

        .academic-icon {
            position: absolute;
            font-size: 24px;
            color: var(--accent-color);
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            background-color: var(--light-bg);
            border-radius: 15px;
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.3);
            padding: 40px;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(197, 165, 114, 0.2);
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, var(--accent-color), var(--primary-color));
        }

        .university-logo {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .university-logo img {
            max-width: 180px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .university-logo img:hover {
            transform: scale(1.05);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.5em;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        }

        .form-section {
            position: relative;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid rgba(197, 165, 114, 0.2);
            border-radius: var(--border-radius);
            background: rgba(255, 255, 255, 0.5);
        }

        .form-section-title {
            position: absolute;
            top: -12px;
            left: 20px;
            background: white;
            padding: 0 10px;
            color: var(--primary-color);
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            opacity: 0.7;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            margin: 8px 0;
            border-radius: 8px;
            border: 2px solid rgba(197, 165, 114, 0.3);
            font-size: 1em;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.9);
            padding-left: 40px;
        }

        input:focus, select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 12px rgba(26, 35, 126, 0.15);
            outline: none;
            background-color: white;
        }

        .submit-button {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 15px 30px;
            font-size: 1.2em;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: var(--border-radius);
            width: 100%;
            margin-top: 30px;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 35, 126, 0.3);
        }

        .submit-button::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0.2),
                rgba(255, 255, 255, 0.05)
            );
            transform: rotate(45deg);
            transition: 0.5s all;
        }

        .submit-button:hover::after {
            transform: rotate(45deg) translate(50%, 50%);
        }

        .decorative-corner {
            position: absolute;
            width: 30px;
            height: 30px;
            border: 2px solid var(--accent-color);
            opacity: 0.3;
        }

        .corner-tl { top: -5px; left: -5px; border-right: 0; border-bottom: 0; }
        .corner-tr { top: -5px; right: -5px; border-left: 0; border-bottom: 0; }
        .corner-bl { bottom: -5px; left: -5px; border-right: 0; border-top: 0; }
        .corner-br { bottom: -5px; right: -5px; border-left: 0; border-top: 0; }

        .section-divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--accent-color);
            opacity: 0.3;
        }

        .section-divider span {
            padding: 0 15px;
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            font-size: 1.1em;
        }

        .login-btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .login-btn {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 1.1em;
            transition: color 0.3s ease;
        }

        .login-btn:hover {
            color: var(--secondary-color);
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }

            .page-header h1 {
                font-size: 2.5em;
            }

            .form-section {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="academic-icons">
            <i class="fas fa-graduation-cap academic-icon" style="top: 20%; left: 10%;"></i>
            <i class="fas fa-book academic-icon" style="top: 40%; right: 15%;"></i>
            <i class="fas fa-university academic-icon" style="bottom: 30%; left: 20%;"></i>
        </div>
        <h1>University Name</h1>
        <p class="motto">Illuminating Minds, Shaping Futures</p>
        <p>Excellence in Education Since [Year]</p>
    </div>

    <div class="container">
        <div class="decorative-corner corner-tl"></div>
        <div class="decorative-corner corner-tr"></div>
        <div class="decorative-corner corner-bl"></div>
        <div class="decorative-corner corner-br"></div>

        <div class="university-logo">
            <img src="university-logo.png" alt="University Logo">
        </div>
        
        <h2>Parent Registration</h2>

        <form method="post" action="">
            <div class="form-section">
                <span class="form-section-title">Personal Information</span>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="ParentFirstName" name="ParentFirstName" placeholder="First Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="ParentLastName" name="ParentLastName" placeholder="Last Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="ParentEmail" name="ParentEmail" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-phone input-icon"></i>
                    <input type="text" id="ParentPhone" name="ParentPhone" placeholder="Phone Number" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="ParentPassword" name="ParentPassword" placeholder="Password" required>
                </div>
            </div>

            <div class="section-divider">
                <span>Student Information</span>
            </div>

            <div class="form-section">
                <span class="form-section-title">Link to Student</span>
                <div class="input-group">
                    <i class="fas fa-user-graduate input-icon"></i>
                    <select id="StudentId" name="StudentId" required>
                        <option value="" disabled selected>Select your child</option>
                        <?php foreach ($students as $student) { ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="submit-button">
                Register <i class="fas fa-arrow-right"></i>
            </button>
        </form>
        
        <div class="login-btn-container">
            <a href="parent_login.php" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Return to Login
            </a>
        </div>
    </div>
</body>
</html>
