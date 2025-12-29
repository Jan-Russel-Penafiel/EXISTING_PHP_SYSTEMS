<?php
require_once 'config/db_connect.php';
require_once 'vendor/autoload.php'; // For QR code generation using Endroid

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    
    // Generate QR Code
    $qr_data = "Name: $name\nEmail: $email\nPurpose: $purpose";
    $qr = new QrCode($qr_data);
    $writer = new PngWriter();
    $qr_filename = 'qrcodes/' . time() . '.png';
    $result = $writer->write($qr);
    $result->saveToFile($qr_filename);
    
    // Insert into database
    $sql = "INSERT INTO visitors (name, email, address, purpose, date_of_birth, qr_code, status) 
            VALUES ('$name', '$email', '$address', '$purpose', '$dob', '$qr_filename', 1)";
    
    if (mysqli_query($conn, $sql)) {
        // Get the newly inserted visitor's ID
        $visitor_id = mysqli_insert_id($conn);
        
        // Start the session and set visitor data
        session_start();
        $_SESSION['visitor_id'] = $visitor_id;
        $_SESSION['visitor_name'] = $name;
        $_SESSION['visitor_email'] = $email;
        
        // Redirect to visitor dashboard
        header("Location: visitor_dashboard.php");
        exit();
    } else {
        $error = "Registration failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fc;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            position: relative;
        }

        h2:after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #3498db;
            margin: 10px auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce4ec;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            background: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #2980b9;
        }

        .error-message {
            background: #fee;
            color: #e74c3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Header Section */
        .header {
            background: #2c3e50;
            padding: 20px 0;
            text-align: center;
            color: white;
        }

        .logo {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* Form Icons */
        .form-group {
            position: relative;
        }

        .form-group i {
            position: absolute;
            right: 15px;
            top: 45px;
            color: #95a5a6;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <i class="fas fa-user-check"></i> Visitor Management System
        </div>
    </div>

    <div class="container">
        <h2>Visitor Registration</h2>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
      
        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Name:</label>
                <input type="text" name="name" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email:</label>
                <input type="email" name="email" required placeholder="Enter your email address">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Address:</label>
                <textarea name="address" required placeholder="Enter your complete address"></textarea>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-clipboard"></i> Purpose:</label>
                <textarea name="purpose" required placeholder="Please state your purpose of visit"></textarea>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-calendar"></i> Date of Birth:</label>
                <input type="date" name="dob" required>
            </div>
            
            <button type="submit"><i class="fas fa-check-circle"></i> Register</button>
        </form>

        
    </div>
</body>
</html> 