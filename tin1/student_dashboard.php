<?php
// Database configuration
require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "";   // Change this to your database password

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
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .student-record {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
            padding: 15px;
            background: #fafafa;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }
        .student-record label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .student-record .info {
            margin-bottom: 10px;
        }
        .student-record img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;  /* Circular frame for the profile picture */
            margin-right: 10px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-btn:hover {
            background-color: #45a049;
        }
        .qr-btn {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .qr-btn:hover {
            background-color: #1976D2;
        }

        /* Modal Styles */
        .modal {
            display: none;  /* Hidden by default */
            position: fixed;
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.4); /* Black with opacity */
        }

        /* Modal Content */
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            text-align: center;
        }

        .modal-content img {
            width: 100%;
            height: auto;
        }

        /* Close Button */
        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            right: 25px;
            top: 0;
            color: #000;
        }
        .close:hover,
        .close:focus {
            color: red;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Portal</h2>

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
                    <div class="info">
                        <label>Profile Picture:</label>
                        <div>
                            <?php if ($student['profile_picture']) { ?>
                                <img src="<?php echo $student['profile_picture']; ?>" alt="Profile Picture">
                            <?php } else { ?>
                                <p>No picture available</p>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="info">
                        <label>Full Name:</label>
                        <p><?php echo $student['fullname']; ?></p>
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
