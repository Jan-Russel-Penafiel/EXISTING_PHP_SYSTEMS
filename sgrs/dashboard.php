<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$teacher_id = $_SESSION['teacher_id'];
$stmt = $conn->prepare("SELECT FirstName, LastName, GmailAccount, Class, Subject, Semester FROM teacher WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $teacher = $result->fetch_assoc();
} else {
    echo "Teacher not found.";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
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

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid #ffd700;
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

        /* Center the welcome message */
        .dashboard-container h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: #1a237e;
        }

        /* Improve teacher info alignment */
        .teacher-info {
            max-width: 800px;
            margin: 0 auto 40px;
        }

        .teacher-info p {
            display: grid;
            grid-template-columns: 200px 1fr;
            align-items: center;
            gap: 20px;
        }

        .teacher-info label {
            text-align: right;
            padding-right: 20px;
            border-right: 2px solid #e0e0e0;
        }

        /* Center and align dropdown container */
        .dropdown-container {
            max-width: 1000px;
            margin: 0 auto;
            grid-template-columns: repeat(2, 1fr);
        }

        /* Adjust subject dropdown to full width */
        .subject-dropdown {
            grid-column: 1 / -1;
        }

        /* Center the submit button */
        button[type="submit"] {
            grid-column: 1 / -1;
            margin: 30px auto 0;
            min-width: 250px;
        }

        /* Improved content alignment */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: transparent;
            padding: 0;
            box-shadow: none;
        }

        /* New styles for dropdowns */
        .dropdown-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .dropdown, .subject-dropdown {
            margin-bottom: 20px;
        }

        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        select:focus {
            border-color: #14274e;
            box-shadow: 0 0 0 2px rgba(20, 39, 78, 0.1);
            outline: none;
        }

        select[multiple] {
            height: 250px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #14274e;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Updated teacher info styling */
        .teacher-info {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .teacher-info p {
            display: flex;
            align-items: center;
            margin: 12px 0;
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .teacher-info label {
            min-width: 180px;
            color: #666;
            font-size: 0.85rem;
        }

        /* Updated button styling */
        button[type="submit"] {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: pointer;
            width: auto;
            min-width: 200px;
            margin: 20px auto;
            display: block;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 39, 78, 0.2);
        }

        /* Updated logout button */
        .logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            margin-top: 30px;
            font-weight: 600;
        }

        .logout:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .sidebar {
                width: 260px;
            }
            
            .content {
                margin-left: 260px;
            }
            
            .sidebar a {
                padding: 12px 25px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 0;
            }
            
            .sidebar h3 {
                padding: 0 20px 15px;
            }
            
            .sidebar a {
                padding: 12px 20px;
            }
            
            .content {
                margin-left: 0;
            }
            
            .sidebar a.logout {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="text-align: center;">Dashboard Menu</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="grading.html"><i class="ri-draft-line"></i> Rubrics Grading</a>
        <a href="display_student.php"><i class="ri-user-line"></i> Students</a>
        <a href="lesson_plan.php"><i class="ri-book-open-line"></i> Lesson Plan</a>
        <a href="rubrics.php"><i class="ri-calendar-check-line"></i> Attendance</a>
        <a href="grade.php"><i class="ri-medal-line"></i> Grades</a>
        <a href="activities.php"><i class="ri-task-line"></i> Activities</a>
        <a class="logout" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
    </div>
    <div class="content">
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($teacher['FirstName']); ?>!</h2>
        <div class="teacher-info">
            <p><label>Name:</label> <?php echo htmlspecialchars($teacher['FirstName'] . ' ' . $teacher['LastName']); ?></p>
            <p><label>Email:</label> <?php echo htmlspecialchars($teacher['GmailAccount']); ?></p>
            <p><label>Class:</label> <?php echo htmlspecialchars($teacher['Class']); ?></p>
            <p><label>Subject:</label> <?php echo htmlspecialchars($teacher['Subject']); ?></p>
            <p><label>Grade and Semester:</label> <?php echo htmlspecialchars($teacher['Semester']); ?></p>
        </div>
       
        <!-- Semester and Subject Dropdowns -->
        <div class="dropdown-container">
            <form action="update_teacher_info.php" method="POST">
                <!-- Class Selection (Single Choice) -->
                <div class="dropdown">
                    <label for="class">Select Strand:</label>
                    <select name="class" id="class">
                        <option value="HUMSS" <?php echo $teacher['Class'] == 'HUMSS' ? 'selected' : ''; ?>>HUMSS</option>
                        <option value="STEM" <?php echo $teacher['Class'] == 'STEM' ? 'selected' : ''; ?>>STEM</option>
                        <option value="ABM" <?php echo $teacher['Class'] == 'ABM' ? 'selected' : ''; ?>>ABM</option>
                        <option value="ICT" <?php echo $teacher['Class'] == 'ICT' ? 'selected' : ''; ?>>ICT</option>

                    </select>
                </div>

                <!-- Semester Selection (Single Choice) -->
                <div class="dropdown">
                    <label for="semester">Select Semester:</label>
                    <select name="semester" id="semester">
                        <option value="Grade 11 1st Semester" <?php echo $teacher['Semester'] == 'Grade 11 1st Semester' ? 'selected' : ''; ?>>Grade 11 1st Semester</option>
                        <option value="Grade 11 2nd Semester" <?php echo $teacher['Semester'] == 'Grade 11 2nd Semester' ? 'selected' : ''; ?>>Grade 11 2nd Semester</option>
                        <option value="Grade 12 1st Semester" <?php echo $teacher['Semester'] == 'Grade 12 1st Semester' ? 'selected' : ''; ?>>Grade 12 1st Semester</option>
                        <option value="Grade 12 2nd Semester" <?php echo $teacher['Semester'] == 'Grade 12 2nd Semester' ? 'selected' : ''; ?>>Grade 12 2nd Semester</option>
                    </select>
                </div>

                <!-- Subject Selection (Multiple Choice) -->
                <div class="subject-dropdown">
                    <label for="subject">Select Subject (Multiple):</label>
                    <select name="subject[]" id="subject" multiple>
                        <!-- Dynamic subjects will be populated by JS -->
                    </select>
                </div>

                <button type="submit" style="margin-top: 10px; padding: 10px 20px; background: #5bc0de; color: white; border: none; border-radius: 5px;">Update</button>
            </form>
        </div>
    </div>
</div>

<script>
 const subjects = {
    HUMSS: {
        "Grade 11 1st Semester": [
            "Oral Communication in Context",
            "Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino",
            "General Mathematics",
            "Introduction to Philosophy of the Human Person",
            "Understanding the Self",
            "Art Appreciation",
            "World Literature",
            "21st Century Literature from the Philippines and the World"
        ],
        "Grade 11 2nd Semester": [
            "Reading and Writing Skills",
            "Statistics and Probability",
            "Tribal Law and Governance",
            "Philippine Politics and Governance",
            "Media and Information Literacy",
            "Creative Writing",
            "The Nature of Communication"
        ],
        "Grade 12 1st Semester": [
            "Media and Information Literacy",
            "Creative Writing",
            "Disciplines and Ideas in the Social Sciences",
            "Contemporary Philippine Arts from the Regions",
            "Understanding Culture, Society, and Politics",
            "Values Education",
            "World History"
        ],
        "Grade 12 2nd Semester": [
            "Entrepreneurship",
            "Trends, Networks and Critical Thinking",
            "Community Engagement, Solidarity, and Citizenship",
            "Creative Media Production",
            "Literary Criticism",
            "Research in the Arts"
        ]
    },
    STEM: {
        "Grade 11 1st Semester": [
            "Basic Calculus",
            "Physics",
            "Biology",
            "Chemistry",
            "Pre-Calculus",
            "Earth and Life Science",
            "Applied Physics",
            "Astronomy"
        ],
        "Grade 11 2nd Semester": [
            "Advanced Physics",
            "Statistics",
            "Earth and Life Science",
            "Introduction to Programming",
            "Robotics",
            "Engineering Drawing",
            "Advanced Mathematics"
        ],
        "Grade 12 1st Semester": [
            "Physical Science",
            "STEM Research Project",
            "Organic Chemistry",
            "Electronics",
            "Applied Economics",
            "Probability and Statistics",
            "Advanced Calculus"
        ],
        "Grade 12 2nd Semester": [
            "STEM Culminating Activity",
            "Research in Science and Technology",
            "Data Science and Analytics",
            "Advanced Robotics",
            "Telecommunications and Networking",
            "Nanoelectronics"
        ]
    },
    ABM: {
        "Grade 11 1st Semester": [
            "Business Math",
            "Principles of Marketing",
            "Business Communication",
            "Fundamentals of Accounting",
            "Introduction to Business",
            "Entrepreneurship",
            "Business Statistics",
            "Principles of Economics"
        ],
        "Grade 11 2nd Semester": [
            "Accounting",
            "Statistics",
            "Principles of Economics",
            "Management",
            "Business Law",
            "Entrepreneurship II",
            "Business Math Applications"
        ],
        "Grade 12 1st Semester": [
            "Business Ethics",
            "Financial Literacy",
            "Organizational Behavior",
            "Cost Accounting",
            "Investment Management",
            "Marketing Strategies",
            "Human Resource Management"
        ],
        "Grade 12 2nd Semester": [
            "ABM Research Project",
            "Entrepreneurship",
            "Digital Marketing",
            "Financial Management",
            "Taxation",
            "Advanced Business Ethics"
        ]
    },
    ICT: {
        "Grade 11 1st Semester": [
            "Introduction to Computing",
            "Web Development Basics",
            "Computer Programming",
            "IT Fundamentals",
            "Introduction to Digital Media",
            "Design Thinking",
            "Graphic Design Fundamentals",
            "Introduction to Artificial Intelligence"
        ],
        "Grade 11 2nd Semester": [
            "Programming Fundamentals",
            "Database Management Systems",
            "Software Engineering",
            "Computer Networks",
            "Cloud Computing",
            "Web Applications",
            "Multimedia Systems"
        ],
        "Grade 12 1st Semester": [
            "Advanced Web Development",
            "Network Essentials",
            "Mobile App Development",
            "Cybersecurity",
            "E-Commerce",
            "Data Science and Analytics",
            "Virtual Reality and Augmented Reality"
        ],
        "Grade 12 2nd Semester": [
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

    function updateSubjects() {
        const classType = document.getElementById('class').value;
        const semester = document.getElementById('semester').value;
        const subjectSelect = document.getElementById('subject');
        
        // Get available subjects for the selected class and semester
        const subjectsList = subjects[classType] ? subjects[classType][semester] : [];

        // Clear previous subjects and add new ones
        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        subjectsList.forEach(subject => {
            const option = document.createElement('option');
            option.value = subject;
            option.textContent = subject;
            subjectSelect.appendChild(option);
        });
    }

    window.onload = function() {
        updateSubjects();
        document.getElementById('class').addEventListener('change', updateSubjects);
        document.getElementById('semester').addEventListener('change', updateSubjects);
    };
</script>


</body>
</html>
