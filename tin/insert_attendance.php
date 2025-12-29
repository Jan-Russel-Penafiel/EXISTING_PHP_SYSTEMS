<?php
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

// Check if data is received from the POST request (QR code scan)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idnumber = $_POST['idnumber'];
    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $yr = $_POST['yr'];
    $section = $_POST['section'];
    $department = $_POST['department'];

    // Prepare SQL query to insert attendance data
    $stmt = $conn->prepare("INSERT INTO attendance (idnumber, fullname, course, yr, section, department) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississ", $idnumber, $fullname, $course, $yr, $section, $department);

    // Execute the query and check if successful
    if ($stmt->execute()) {
        echo "Attendance recorded successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Close the connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner</title>
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
</head>
<body>
    <h2>Scan QR Code to Mark Attendance</h2>
    <div id="qr-reader" style="width: 600px; height: 400px;"></div>

    <form id="attendanceForm" method="POST" action="insert_attendance.php">
        <input type="hidden" name="idnumber" id="idnumber">
        <input type="hidden" name="fullname" id="fullname">
        <input type="hidden" name="course" id="course">
        <input type="hidden" name="yr" id="yr">
        <input type="hidden" name="section" id="section">
        <input type="hidden" name="department" id="department">
    </form>

    <script>
        // Initialize QR code reader
        const html5QrCode = new Html5Qrcode("qr-reader");

        // Function to handle QR code scan result
        function onScanSuccess(decodedText, decodedResult) {
            // Assuming QR data contains fields in a known format (ID, Full Name, Course, etc.)
            const qrData = decodedText.split(',');

            // Populate the form with data from QR code
            document.getElementById("idnumber").value = qrData[0]; // ID Number
            document.getElementById("fullname").value = qrData[1]; // Full Name
            document.getElementById("course").value = qrData[2];   // Course
            document.getElementById("yr").value = qrData[3];       // Year
            document.getElementById("section").value = qrData[4];  // Section
            document.getElementById("department").value = qrData[5]; // Department

            // Submit the form to insert the data into the attendance table
            document.getElementById("attendanceForm").submit();
        }

        // Start scanning QR code
        html5QrCode.start({ facingMode: "environment" }, {
            fps: 10, // Frames per second
            qrbox: 250 // Size of QR scanning box
        }).then(() => {
            console.log("QR code scanner started.");
        }).catch(err => {
            console.log("Error starting QR scanner: " + err);
        });
    </script>
</body>
</html>
