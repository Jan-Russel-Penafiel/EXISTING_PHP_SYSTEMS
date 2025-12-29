<?php
// Database connection
$host = "localhost"; 
$dbname = "sytem1"; 
$user = "root"; 
$password = "0922"; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle QR scan data (AJAX request)
if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $timeIn = date('Y-m-d H:i:s'); // Current time as time_in

    // Update the 'users' table with the scan data (time_in)
    $stmt = $pdo->prepare("UPDATE users SET time_in = :time_in WHERE username = :username AND role = 'employee'");
    $stmt->bindParam(':time_in', $timeIn);
    $stmt->bindParam(':username', $username);
    if ($stmt->execute()) {
        echo "Time In recorded for " . htmlspecialchars($username);
    } else {
        echo "Failed to record Time In. Please try again.";
    }
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner</title>
    <script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>
    <style>
        #video {
            width: 100%;
            height: auto;
            border: 1px solid black;
            margin-bottom: 10px;
        }
        #scanResult {
            font-size: 18px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>QR Code Scanner</h2>
    <video id="video" autoplay></video>
    <div id="scanResult">Scan a QR Code</div>

    <script>
        const video = document.getElementById('video');
        const resultElement = document.getElementById('scanResult');

        async function initCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } });
                video.srcObject = stream;
                video.setAttribute('playsinline', true); // For iOS compatibility
                requestAnimationFrame(scanQRCode);
            } catch (err) {
                console.error("Error accessing camera: ", err);
                resultElement.innerText = "Error accessing camera.";
            }
        }

        function scanQRCode() {
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = video.videoHeight;
                canvas.width = video.videoWidth;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
                const code = jsQR(imageData.data, canvas.width, canvas.height);

                if (code) {
                    const username = code.data; // Assuming QR code contains username
                    resultElement.innerText = `QR Code Detected: ${username}. Recording Time In...`;

                    // Send data to the server
                    fetch('qr_scanner.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `username=${encodeURIComponent(username)}`
                    })
                    .then(response => response.text())
                    .then(data => {
                        resultElement.innerText = data;
                    })
                    .catch(error => {
                        resultElement.innerText = "Error recording time. Please try again.";
                        console.error("Error:", error);
                    });

                    stopCamera();
                }
            }
            requestAnimationFrame(scanQRCode);
        }

        function stopCamera() {
            const stream = video.srcObject;
            const tracks = stream.getTracks();
            tracks.forEach(track => track.stop());
        }

        window.onload = initCamera;
    </script>
</body>
</html>
