<?php
// Database configuration
require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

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

// Fetch all student data from the database
$query = "SELECT * FROM student_acc";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    // Display student data
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
} else {
    $students = [];
}

$conn->close();

function generateQRCode($idnumber, $fullname, $course, $yr, $section, $department) {
    // Create QR data with the provided student information
    $qrData = "https://alert-gator-regularly.ngrok-free.app/tin/attendance.php?idnumber=$idnumber&fullname=" . urlencode($fullname) . "&course=" . urlencode($course) . "&yr=$yr&section=" . urlencode($section) . "&department=" . urlencode($department);

    // Ensure the 'qr_codes' directory exists
    $dir = 'qr_code';
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);  // Create the directory if it doesn't exist
    }

    // Generate the QR code
    $qrCode = new QrCode($qrData);
    $writer = new PngWriter();
    
    // Create a unique file name for the QR code
    $imagePath = $dir . '/' . uniqid('qr_') . '.png';
    
    // Save the generated QR code to the file
    $result = $writer->write($qrCode);
    $result->saveToFile($imagePath);

    return $imagePath;  // Return the path to the saved QR code
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1a237e;    /* Deeper blue */
            --secondary-color: #ffd700;  /* Rich gold */
            --accent-color: #6a1b9a;     /* Royal purple */
            --success-color: #2e7d32;    /* Forest green */
            --text-color: #1a1a1a;       /* Near black */
            --text-light: #757575;       /* Medium gray */
            --background: #f5f7fa;       /* Cool light background */
            --card-bg: #ffffff;          /* Pure white */
            --gradient-primary: linear-gradient(135deg, #1a237e, #3949ab);
            --gradient-accent: linear-gradient(135deg, #ffd700, #ffa000);
            --card-shadow: 0 10px 20px rgba(0,0,0,0.08);
            --hover-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: var(--text-color);
        }

        .header {
            background: var(--gradient-primary);
            padding: 25px 0;
            border-bottom: 3px solid var(--secondary-color);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .school-logo img {
            width: 60px;
            height: 60px;
            transition: transform 0.3s ease;
        }

        .school-logo img:hover {
            transform: scale(1.1);
        }

        .school-info {
            color: white;
        }

        .school-name {
            font-size: 2em;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            margin: 0;
        }

        .school-motto {
            font-size: 1em;
            color: var(--text-light);
            font-style: italic;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        .dashboard-title {
            text-align: center;
            color: var(--primary-color);
            font-size: 2.5em;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }

        .dashboard-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, var(--secondary-color), var(--accent-color));
            border-radius: 2px;
        }

        .student-record {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
            padding: 30px;
            background: linear-gradient(145deg, #ffffff, #f5f7fa);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .student-record:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .student-record::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: var(--gradient-accent);
            border-radius: 0 4px 4px 0;
        }

        .info {
            position: relative;
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(0,0,0,0.05);
            backdrop-filter: blur(5px);
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .info:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow);
        }

        .info label {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
        }

        .info p {
            margin: 0;
            color: var(--text-color);
            font-size: 1.1em;
            line-height: 1.4;
        }

        .profile-section {
            text-align: center;
            grid-column: 1 / -1;
        }

        .profile-picture {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid var(--secondary-color);
            padding: 3px;
            background: white;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
        }

        .profile-picture:hover {
            transform: scale(1.05) rotate(5deg);
            border-color: var(--accent-color);
        }

        .qr-btn {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 35px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            cursor: pointer;
            margin: 20px auto;
            display: block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .qr-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-accent);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }

        .qr-btn:hover::before {
            opacity: 1;
        }

        .qr-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, var(--accent-color), var(--primary-color));
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
        }

        .modal-content {
            background: linear-gradient(145deg, #ffffff, #f5f7fa);
            border: 1px solid rgba(255,255,255,0.2);
            margin: 5% auto;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease-out;
            transform-origin: center;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-100px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content h3 {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            margin-bottom: 25px;
            font-size: 1.8em;
            text-align: center;
        }

        .close {
            position: absolute;
            right: 25px;
            top: 25px;
            font-size: 28px;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .close:hover {
            background: rgba(0,0,0,0.1);
            color: var(--primary-color);
            transform: rotate(90deg);
        }

        .loading {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: var(--secondary-color);
            animation: spin 1s ease-in-out infinite;
            filter: drop-shadow(0 0 10px rgba(255,215,0,0.5));
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .student-name {
            animation: float 3s ease-in-out infinite;
            color: var(--primary-color);
            font-weight: 700;
            margin: 15px 0;
            font-size: 1.8em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .school-logo {
                justify-content: center;
                margin-bottom: 10px;
            }

            .container {
                width: 92%;
                margin: 20px auto;
            }

            .dashboard-title {
                font-size: 2em;
            }

            .student-record {
                grid-template-columns: 1fr;
                padding: 20px;
            }

            .profile-section {
                text-align: center;
            }

            .qr-btn {
                width: 100%;
                padding: 10px;
            }

            .modal-content {
                width: 95%;
                padding: 20px;
            }

            .school-name {
                font-size: 1.5em;
            }

            .profile-picture {
                width: 140px;
                height: 140px;
            }

            .student-name {
                font-size: 1.5em;
            }
        }

        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--background);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-color);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="school-logo">
                <img src="sksu-logo.png" alt="School Logo">
                <div class="school-info">
                    <h1 class="school-name">Sultan Kudarat State University</h1>
                    <p class="school-motto">Your School Motto Here</p>
                </div>
            </div>
        </div>
    </header>
    <div class="container">
        <h2 class="dashboard-title">Student Portal</h2>

        <?php if (empty($students)) { ?>
            <div class="message error">
                <p>No student data found.</p>
            </div>
        <?php } else { ?>
            <?php foreach ($students as $student) { 
                // Generate the QR code image path for the current student
                $qrImagePath = generateQRCode($student['idnumber'], $student['fullname'], $student['course'], $student['yr'], $student['section'], $student['department']);
                ?>
                <div class="student-record">
                    <div class="profile-section">
                        <?php if ($student['profile_picture']) { ?>
                            <img class="profile-picture" src="<?php echo $student['profile_picture']; ?>" alt="Profile Picture">
                        <?php } else { ?>
                            <img class="profile-picture" src="path/to/default-avatar.png" alt="Default Profile Picture">
                        <?php } ?>
                        <h3 class="student-name"><?php echo $student['fullname']; ?></h3>
                    </div>
                    
                    <div class="info">
                        <label>ID Number:</label>
                        <p><?php echo $student['idnumber']; ?></p>
                    </div>
                    <div class="info">
                        <label>Email:</label>
                        <p><?php echo $student['gmail']; ?></p>
                    </div>
                    <div class="info">
                        <label>Course:</label>
                        <p><?php echo $student['course']; ?></p>
                    </div>
                    <div class="info">
                        <label>Year:</label>
                        <p><?php echo $student['yr']; ?></p>
                    </div>
                    <div class="info">
                        <label>Section:</label>
                        <p><?php echo $student['section']; ?></p>
                    </div>
                    <div class="info">
                        <label>Department:</label>
                        <p><?php echo $student['department']; ?></p>
                    </div>

                    <!-- Generate QR Code Modal -->
                    <button class="qr-btn" onclick="openModal('<?php echo $student['idnumber']; ?>',
                     '<?php echo $student['fullname']; ?>', '<?php echo $student['course']; ?>',
                      '<?php echo $student['yr']; ?>', '<?php echo $student['section']; ?>', '<?php echo $student['department']; ?>', '<?php echo $qrImagePath; ?>')">Generate QR Code</button>

                    <!-- Modal -->
                   
                </div>
            <?php } ?>
        <?php } ?>
    </div>
    <div id="qrModal-<?php echo $student['idnumber']; ?>" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('<?php echo $student['idnumber']; ?>')">&times;</span>
                            <h3>QR Code for <?php echo $student['fullname']; ?></h3>
                            <img id="qrCodeImage-<?php echo $student['idnumber']; ?>" src="" alt="QR Code">
                        </div>
                    </div>
    <script>
        // Open Modal with QR Code
        function openModal(idnumber, fullname, course, yr, section, department, qrImagePath) {
            var modal = document.getElementById("qrModal-" + idnumber);
            var img = document.getElementById("qrCodeImage-" + idnumber);
            img.src = qrImagePath;  // Set QR code image source to generated path
            modal.style.display = "block";
        }

        // Close Modal
        function closeModal(idnumber) {
            var modal = document.getElementById("qrModal-" + idnumber);
            modal.style.display = "none";
        }

        // Close the modal if the user clicks anywhere outside of the modal
        window.onclick = function(event) {
            var modals = document.getElementsByClassName("modal");
            for (var i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>
