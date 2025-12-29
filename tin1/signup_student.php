<?php
require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Database configuration
$host = "localhost";
$dbname = "e_event";
$username = "root";
$password = "";

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = ""; 
$idnumber = $fullname = $course = $yr = $section = $department = $gmail = $password = $screening = $profilePicture = ""; 
$qrCode = ''; 
$screeningDetails = [];

// Fetch screening details from the database
$screeningQuery = "SELECT * FROM screening WHERE screening = 'Mass Dance' LIMIT 1";
$result = $conn->query($screeningQuery);

if ($result->num_rows > 0) {
    $screeningDetails = $result->fetch_assoc();
} else {
    $error = "Screening details not found.";
    $screeningDetails = [
        'screening' => '',
        'date' => '',
        'time' => '',
        'venue' => ''
    ];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $screening = $_POST['screening'] ?? '';
    $idnumber = $_POST['idnumber'] ?? '';
    $fullname = htmlspecialchars($_POST['fullname'] ?? '');
    $course = htmlspecialchars($_POST['course'] ?? '');
    $yr = $_POST['yr'] ?? '';
    $section = htmlspecialchars($_POST['section'] ?? '');
    $department = htmlspecialchars($_POST['department'] ?? '');
    $gmail = filter_var($_POST['gmail'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    // Handle file upload for profile picture
    $profilePicture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileType = $_FILES['profile_picture']['type'];
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $uploadDir = 'uploads/';

        if (in_array($fileType, $allowedTypes)) {
            $fileName = uniqid() . '-' . $fileName;
            $destFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($fileTmpPath, $destFilePath)) {
                $profilePicture = $destFilePath; 
            } else {
                $error = "Error uploading profile picture.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and GIF files are allowed.";
        }
    }

    $stmt = $conn->prepare("INSERT INTO student_acc (idnumber, fullname, course, yr, section, department, gmail, password, screening, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississssss", $idnumber, $fullname, $course, $yr, $section, $department, $gmail, $password, $screening, $profilePicture);

   // Inside the form submission logic after the database insert
if ($stmt->execute()) {
    // Update the success message and QR code data
    if (!empty($screeningDetails['screening']) && !empty($screeningDetails['date']) && !empty($screeningDetails['time']) && !empty($screeningDetails['venue'])) {
        $success = "Registration successful! See you at the {$screeningDetails['screening']} screening on {$screeningDetails['date']} at {$screeningDetails['time']} in {$screeningDetails['venue']}. Please take a screenshot of your QR code for your attendance.";
    } else {
        $success = "Registration successful! However, screening details are currently unavailable.";
    }

    // Modify the QR code data to include only the idnumber
    $qrData = $idnumber;  // Only include the idnumber in the QR code

    // Generate the QR code with the new data
    $qrCode = generateQRCode($qrData);

    // Reset form fields
    $idnumber = $fullname = $course = $yr = $section = $department = $gmail = $password = $screening = $profilePicture = "";
} else {
    $error = "Error: " . $stmt->error;
}


    $stmt->close();
}

$conn->close();

function generateQRCode($data) {
    $dir = 'qr_code';
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }

    $qrCode = new QrCode($data);
    $writer = new PngWriter();
    
    $imagePath = $dir . '/' . uniqid('qr_') . '.png';
    $result = $writer->write($qrCode);
    $result->saveToFile($imagePath);

    return $imagePath;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Sign-Up</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        .container { width: 80%; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); }
        h2 { text-align: center; color: #333; }
        form label { display: block; margin: 10px 0 5px; }
        input[type="text"], input[type="email"], input[type="number"], input[type="password"], input[type="file"], select {
            width: 92%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ddd;
        }
        input[type="submit"] { width: 100%; padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 5px; }
        input[type="submit"]:hover { background-color: #45a049; }
        .message { text-align: center; margin: 20px 0; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Sign-Up</h2>

    <?php 
    if (isset($success) && $success) { 
        echo "<div class='message success'><p>$success</p>";
        echo "<img src='$qrCode' alt='QR Code' style='width:200px;height:200px;'></div>";
    } 
    if (isset($error) && $error) { 
        echo "<div class='message error'><p>$error</p></div>";
    } 
    
    // If no success message, display the form
    if (!isset($success) || !$success) { 
        // Ensure variables are set to avoid undefined index errors
        $screening = isset($screening) ? $screening : '';
        $idnumber = isset($idnumber) ? $idnumber : '';
        $fullname = isset($fullname) ? $fullname : '';
        $gmail = isset($gmail) ? $gmail : '';
        $password = isset($password) ? $password : '';
        ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="profile_picture">Profile Picture</label>
            <input type="file" name="profile_picture" accept="image/*" required> 

            <label for="screening">Screening</label>
<select name="screening" id="screening" required>
    <option value="Mass Dance" <?php echo ($screening == 'Mass Dance') ? 'selected' : ''; ?>>Mass Dance</option>
    <option value="Mr. Intramurals" <?php echo ($screening == 'Mr. Intramurals') ? 'selected' : ''; ?>>Mr. Intramurals</option>
    <option value="Ms. Intramurals" <?php echo ($screening == 'Ms. Intramurals') ? 'selected' : ''; ?>>Ms. Intramurals</option>
    <option value="Vocalist" <?php echo ($screening == 'Vocalist') ? 'selected' : ''; ?>>Vocalist</option>
    <option value="Singers" <?php echo ($screening == 'Singers') ? 'selected' : ''; ?>>Singers</option>
</select>


            <label for="idnumber">ID Number</label>
            <input type="number" id="idnumber" name="idnumber" value="<?php echo htmlspecialchars($idnumber); ?>" required maxlength="5" min="1">

            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>" required>

            <!-- Course -->
            <div class="label-group">
                <label for="course">Course:</label>
                <select id="course" name="course" required>
                    <option value="">Select Course</option>
                    <option value="Computer Science" <?php echo ($course == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                    <option value="Information Technology" <?php echo ($course == 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                    <option value="Information System" <?php echo ($course == 'Information System') ? 'selected' : ''; ?>>Information System</option>
                    <option value="Industrial Technology" <?php echo ($course == 'Industrial Technology') ? 'selected' : ''; ?>>Industrial Technology</option>
                    <option value="Civil Engineering" <?php echo ($course == 'Civil Engineering') ? 'selected' : ''; ?>>Civil Engineering</option>
                    <option value="Computer Engineering" <?php echo ($course == 'Computer Engineering') ? 'selected' : ''; ?>>Computer Engineering</option>
                    <option value="Electrical Engineering" <?php echo ($course == 'Electrical Engineering') ? 'selected' : ''; ?>>Electrical Engineering</option>
                    <option value="Automotive Technology" <?php echo ($course == 'Automotive Technology') ? 'selected' : ''; ?>>Automotive Technology</option>
                    <option value="Technical Vocational Education" <?php echo ($course == 'Technical Vocational Education') ? 'selected' : ''; ?>>Technical Vocational Education</option>
                </select>
            </div>

            <!-- Year -->
            <div class="label-group">
                <label for="yr">Year:</label>
                <select id="yr" name="yr" required>
                    <option value="">Select Year</option>
                    <option value="1" <?php echo ($yr == '1') ? 'selected' : ''; ?>>1</option>
                    <option value="2" <?php echo ($yr == '2') ? 'selected' : ''; ?>>2</option>
                    <option value="3" <?php echo ($yr == '3') ? 'selected' : ''; ?>>3</option>
                    <option value="4" <?php echo ($yr == '4') ? 'selected' : ''; ?>>4</option>
                </select>
            </div>

            <!-- Section -->
            <div class="label-group">
                <label for="section">Section:</label>
                <select id="section" name="section">
                    <option value="">Select Section</option>
                    <option value="A" <?php echo ($section == 'A') ? 'selected' : ''; ?>>A</option>
                    <option value="B" <?php echo ($section == 'B') ? 'selected' : ''; ?>>B</option>
                    <option value="C" <?php echo ($section == 'C') ? 'selected' : ''; ?>>C</option>
                    <option value="D" <?php echo ($section == 'D') ? 'selected' : ''; ?>>D</option>
                    <option value="E" <?php echo ($section == 'E') ? 'selected' : ''; ?>>E</option>
                    <option value="F" <?php echo ($section == 'F') ? 'selected' : ''; ?>>F</option>
                    <option value="G" <?php echo ($section == 'G') ? 'selected' : ''; ?>>G</option>
                </select>
            </div>

            <div class="label-group">
                <label for="department">Department:</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="CSS" <?php echo ($department == 'CSS') ? 'selected' : ''; ?>>CSS</option>
                    <option value="ESO" <?php echo ($department == 'ESO') ? 'selected' : ''; ?>>ESO</option>
                    <option value="NABA" <?php echo ($department == 'NABA') ? 'selected' : ''; ?>>NABA</option>
                </select>
            </div>

            <label for="gmail">Email</label>
            <input type="email" id="gmail" name="gmail" value="<?php echo htmlspecialchars($gmail); ?>" required pattern="^[a-zA-Z0-9._%+-]+@sksu\.edu\.ph$" title="Email must be in the format username@sksu.edu.ph">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required minlength="8">

            <input type="submit" value="Register">
        </form>
    <?php } ?>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector("form");

        form.addEventListener("submit", function(event) {
            // Validate ID Number (must be a 5-digit number)
            const idnumber = document.getElementById("idnumber").value;
            if (idnumber.length !== 5 || isNaN(idnumber)) {
                alert("ID Number must be a 5-digit number.");
                event.preventDefault(); // Prevent form submission
                return;
            }

            // Validate email format (must match the pattern "username@sksu.edu.ph")
            const email = document.getElementById("gmail").value;
            const emailPattern = /^[a-zA-Z0-9._%+-]+@sksu\.edu\.ph$/;
            if (!emailPattern.test(email)) {
                alert("Email must be in the format username@sksu.edu.ph");
                event.preventDefault(); // Prevent form submission
                return;
            }

            // Validate password (numbers only)
            const password = document.getElementById("password").value;
            const passwordPattern = /^\d+$/;  // Accepts only numbers
            if (!passwordPattern.test(password)) {
                alert("Password must contain numbers only.");
                event.preventDefault(); // Prevent form submission
                return;
            }

            // Additional validation can be added for other fields as needed
        });
    });
</script>


</body>
</html>
