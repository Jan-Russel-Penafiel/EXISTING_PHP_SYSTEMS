<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner</title>
    <style>
        /* Prevent scrolling */
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden; /* Prevent scrolling */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
            font-size: 28px;
            text-align: center;
        }
        .scanner-container {
            width: 100%;
            max-width: 480px;
            height: 60vh;
            margin-top: 0px;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: rgba(0, 0, 0, 0.5);
        }
        #preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 12px;
        }
        .form-container {
            width: 100%;
            max-width: 480px;
            margin-top: 5px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        input[type="text"], select, button {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        button:active {
            transform: translateY(0);
        }
        .scanned-id {
            margin-top: 10px;
            font-weight: bold;
            color: #007bff;
            font-size: 18px;
            text-align: center;
        }
        .status-container {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
        }
        .error-message {
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }
        @media (max-width: 600px) {
            .scanner-container {
                height: 50vh;
            }
            h1 {
                font-size: 24px;
            }
        }
    </style>

    <!-- Instascan library for QR code scanning -->
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
</head>
<body>

<h1>QR Code Scanner</h1>

<div class="scanner-container">
    <video id="preview" autoplay></video>
    <div class="overlay"></div>
</div>

<div class="form-container">
    <!-- Form to submit scanned result (handled by AJAX) -->
    <form id="attendanceForm" action="attendance.php" method="post" onsubmit="submitAttendance(event)">
        <input type="hidden" name="mark_attendance" value="1">
        
        <!-- ID Number Input (manual typing and QR scan) -->
        <input type="text" name="idnumber" id="idnumber" placeholder="ID Number" required readonly>

        <!-- Display scanned ID -->
        <div class="scanned-id" id="scanned-id"></div>

        <!-- Status selection (visible with options) -->
        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <option value="Present">Present</option>
            <option value="Late">Late</option>
        </select>

        <button type="submit">Submit Attendance</button>
    </form>

    <!-- Error message for no camera access -->
    <div id="error-message" class="error-message" style="display: none;">Error: Camera access not available.</div>
</div>

<script>
    // Initialize Instascan scanner
    let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });

    scanner.addListener('scan', function(content) {
        // When QR code is scanned, set value to idnumber input and display scanned ID
      // When QR code is scanned, set value to idnumber input and display scanned ID
document.getElementById('idnumber').value = content;
document.getElementById('scanned-id').innerText = content;

    });

    // Ask for camera permission and start scanning
    Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
            // Check if a back camera is available, otherwise fallback to the first camera
            let backCamera = cameras.find(camera => camera.name.toLowerCase().includes('back') || camera.name.toLowerCase().includes('rear'));
            if (backCamera) {
                // If the back camera is found, start scanning
                scanner.start(backCamera).then(function() {
                    // Apply the correct orientation for the back camera (typically no rotation needed)
                    document.getElementById('preview').style.transform = 'rotate(0deg)';
                });
            } else {
                // If no specific back camera, start with the first camera (could be front or back)
                scanner.start(cameras[0]).then(function() {
                    // Apply the correct orientation for the front camera (typically need a 180-degree rotation)
                    document.getElementById('preview').style.transform = 'rotate(180deg)';
                });
            }
        } else {
            // Show error message if no camera is available
            document.getElementById('error-message').style.display = 'block';
        }
    }).catch(function(e) {
        console.error(e);
        alert("Error: " + e);
    });

  // Function to submit attendance using AJAX
function submitAttendance(event) {
    event.preventDefault(); // Prevent form submission

    // Add scanned QR code value into the form
    const idnumber = document.getElementById('idnumber').value;

    if (idnumber) {
        // Prepare form data to send via AJAX
        var formData = new FormData(document.getElementById('attendanceForm'));

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'attendance.php', true);

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                console.log(xhr.responseText);
                alert("Attendance marked successfully for " + idnumber);  // Updated alert message
                // Optionally, clear the form after submission
                document.getElementById('attendanceForm').reset();
            }
        };

        xhr.send(formData);
    } else {
        alert("Please scan a valid QR code.");
    }
}

</script>

</body>
</html>
