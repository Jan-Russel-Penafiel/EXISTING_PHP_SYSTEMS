<?php
// File: signup.php

// Database connection details
$servername = "localhost"; // Change this if your DB server is hosted elsewhere
$username = "root";        // Replace with your DB username
$password = "0922";        // Replace with your DB password
$dbname = "sgrs";          // Replace with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $gmailAccount = $_POST['GmailAccount'];
    $password = $_POST['Password']; // In production, hash this using password_hash

    // Handle multiple select inputs (Class, Semester, Subject)
    $class = isset($_POST['Class']) ? $_POST['Class'] : '';  // Check if Class is selected
    $semester = isset($_POST['Semester']) ? $_POST['Semester'] : '';  // Check if Semester is selected
    $subject = isset($_POST['Subject']) ? implode(",", $_POST['Subject']) : '';  // Handle if no Subject is selected

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO teacher (FirstName, LastName, GmailAccount, Password, Class, Semester, Subject) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $firstName, $lastName, $gmailAccount, $password, $class, $semester, $subject);

    // Execute the query
    if ($stmt->execute()) {
        echo "New teacher registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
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
    <title>Teacher Signup</title>
    <script>
        // Subjects for each class and semester
        const subjects = {
            HUMSS: {
                "Grade 11 - 1st Semester": [
                    "Oral Communication in Context",
            "Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino",
            "General Mathematics",
            "Introduction to Philosophy of the Human Person",
            "Understanding the Self",
            "Art Appreciation",
            "World Literature",
            "21st Century Literature from the Philippines and the World"
                ],
                "Grade 11 - 2nd Semester": [
                    "Reading and Writing Skills",
            "Statistics and Probability",
            "Tribal Law and Governance",
            "Philippine Politics and Governance",
            "Media and Information Literacy",
            "Creative Writing",
            "The Nature of Communication"
                ],
                "Grade 12 - 1st Semester": [
                    "Media and Information Literacy",
            "Creative Writing",
            "Disciplines and Ideas in the Social Sciences",
            "Contemporary Philippine Arts from the Regions",
            "Understanding Culture, Society, and Politics",
            "Values Education",
            "World History"
                ],
                "Grade 12 - 2nd Semester": [
                    "Entrepreneurship",
            "Trends, Networks and Critical Thinking",
            "Community Engagement, Solidarity, and Citizenship",
            "Creative Media Production",
            "Literary Criticism",
            "Research in the Arts"
                ]
            },
            STEM: {
                "Grade 11 - 1st Semester": [
                    "Basic Calculus",
            "Physics",
            "Biology",
            "Chemistry",
            "Pre-Calculus",
            "Earth and Life Science",
            "Applied Physics",
            "Astronomy"
                ],
                "Grade 11 - 2nd Semester": [
                    "Advanced Physics",
            "Statistics",
            "Earth and Life Science",
            "Introduction to Programming",
            "Robotics",
            "Engineering Drawing",
            "Advanced Mathematics"
                ],
                "Grade 12 - 1st Semester": [
                    "Physical Science",
            "STEM Research Project",
            "Organic Chemistry",
            "Electronics",
            "Applied Economics",
            "Probability and Statistics",
            "Advanced Calculus"
                ],
                "Grade 12 - 2nd Semester": [
                    "STEM Culminating Activity",
            "Research in Science and Technology",
            "Data Science and Analytics",
            "Advanced Robotics",
            "Telecommunications and Networking",
            "Nanoelectronics"
                ]
            },
            ABM: {
                "Grade 11 - 1st Semester": [
                    "Business Math",
            "Principles of Marketing",
            "Business Communication",
            "Fundamentals of Accounting",
            "Introduction to Business",
            "Entrepreneurship",
            "Business Statistics",
            "Principles of Economics"
                ],
                "Grade 11 - 2nd Semester": [
                    "Accounting",
            "Statistics",
            "Principles of Economics",
            "Management",
            "Business Law",
            "Entrepreneurship II",
            "Business Math Applications"
                ],
                "Grade 12 - 1st Semester": [
                    "Business Ethics",
            "Financial Literacy",
            "Organizational Behavior",
            "Cost Accounting",
            "Investment Management",
            "Marketing Strategies",
            "Human Resource Management"
                ],
                "Grade 12 - 2nd Semester": [
                    "ABM Research Project",
            "Entrepreneurship",
            "Digital Marketing",
            "Financial Management",
            "Taxation",
            "Advanced Business Ethics"
                ]
            },
            ICT: {
        "Grade 11 - 1st Semester": [
            "Introduction to Computing",
            "Web Development Basics",
            "Computer Programming",
            "IT Fundamentals",
            "Introduction to Digital Media",
            "Design Thinking",
            "Graphic Design Fundamentals",
            "Introduction to Artificial Intelligence"
        ],
        "Grade 11 - 2nd Semester": [
            "Programming Fundamentals",
            "Database Management Systems",
            "Software Engineering",
            "Computer Networks",
            "Cloud Computing",
            "Web Applications",
            "Multimedia Systems"
        ],
        "Grade 12 - 1st Semester": [
            "Advanced Web Development",
            "Network Essentials",
            "Mobile App Development",
            "Cybersecurity",
            "E-Commerce",
            "Data Science and Analytics",
            "Virtual Reality and Augmented Reality"
        ],
        "Grade 12 - 2nd Semester": [
            "ICT Research Project",
            "Cloud Computing and Big Data",
            "Cybersecurity in Digital Systems",
            "Artificial Intelligence",
            "Machine Learning",
            "Blockchain Technology",
            "Digital Forensics"
        ]
    }
        };

        // Function to update subjects based on class and semester
        function updateSubjects() {
            const classSelected = document.getElementById("Class").value;
            const semesterSelected = document.getElementById("Semester").value;
            const subjectDropdown = document.getElementById("Subject");

            // Clear current subject options
            subjectDropdown.innerHTML = "";

            // Populate subjects based on class and semester
            if (subjects[classSelected] && subjects[classSelected][semesterSelected]) {
                subjects[classSelected][semesterSelected].forEach(subject => {
                    const option = document.createElement("option");
                    option.value = subject;
                    option.textContent = subject;
                    subjectDropdown.appendChild(option);
                });
            }
        }
    </script>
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

        select[multiple] {
            height: 200px;
            padding: 10px;
            padding-left: 15px;
            background: white;
        }

        select[multiple] option {
            padding: 8px;
            margin: 2px 0;
            border-radius: 4px;
        }

        select[multiple] option:hover {
            background-color: rgba(26, 35, 126, 0.1);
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

        /* Add new styles for form sections */
        .form-wrapper {
            position: relative;
            padding: 20px;
        }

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

        /* Enhanced responsive styles */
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
            <!-- Add academic-themed icons as background decoration -->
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
        
        <h2>Faculty Registration</h2>
        <form method="post" action="" onsubmit="return validateForm()">
            <div class="form-section">
                <span class="form-section-title">Personal Information</span>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="FirstName" name="FirstName" placeholder="First Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="LastName" name="LastName" placeholder="Last Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="GmailAccount" name="GmailAccount" placeholder="Gmail Account" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="Password" name="Password" placeholder="Password" required>
                </div>
            </div>

            <div class="section-divider">
                <span>Academic Details</span>
            </div>

            <div class="form-section">
                <span class="form-section-title">Class and Semester</span>
                <div class="input-group">
                    <i class="fas fa-school input-icon"></i>
                    <select id="Class" name="Class" required onchange="updateSubjects()">
                        <option value="HUMSS">HUMSS</option>
                        <option value="STEM">STEM</option>
                        <option value="ABM">ABM</option>
                        <option value="ICT">ICT</option>
                    </select>
                </div>
                <div class="input-group">
                    <i class="fas fa-calendar-alt input-icon"></i>
                    <select id="Semester" name="Semester" required onchange="updateSubjects()">
                        <option value="Grade 11 - 1st Semester">Grade 11 - 1st Semester</option>
                        <option value="Grade 11 - 2nd Semester">Grade 11 - 2nd Semester</option>
                        <option value="Grade 12 - 1st Semester">Grade 12 - 1st Semester</option>
                        <option value="Grade 12 - 2nd Semester">Grade 12 - 2nd Semester</option>
                    </select>
                </div>
            </div>

            <div class="form-section">
                <span class="form-section-title">Subject(s)</span>
                <div class="input-group">
                    <i class="fas fa-book input-icon"></i>
                    <select id="Subject" name="Subject[]" multiple required>
                        <!-- Subject options will be dynamically populated based on Class or Semester -->
                    </select>
                </div>
            </div>

            <button type="submit" class="submit-button">
                Register <i class="fas fa-arrow-right"></i>
            </button>
        </form>
        
        <div class="login-btn-container">
            <a href="login.php" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Return to Login
            </a>
        </div>
    </div>

    <script>
        // Add this new validation function
        function validateForm() {
            const password = document.getElementById('Password').value;
            const email = document.getElementById('GmailAccount').value;
            const subjects = document.getElementById('Subject');
            
            // Password validation
            if (password.length < 8) {
                alert('Password must be at least 8 characters long');
                return false;
            }

            // Email validation
            if (!email.endsWith('@gmail.com')) {
                alert('Please enter a valid Gmail address');
                return false;
            }

            // Subject selection validation
            if (subjects.selectedOptions.length === 0) {
                alert('Please select at least one subject');
                return false;
            }

            return true;
        }

        // Add this for better UX
        document.addEventListener('DOMContentLoaded', function() {
            updateSubjects(); // Initialize subjects on page load
            
            // Add animation to form submission
            document.querySelector('form').addEventListener('submit', function(e) {
                if (validateForm()) {
                    document.querySelector('input[type="submit"]').style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        document.querySelector('input[type="submit"]').style.transform = 'scale(1)';
                    }, 100);
                } else {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

