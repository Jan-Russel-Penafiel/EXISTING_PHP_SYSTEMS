<?php
session_start();  // Start session to store user login state

// Database configuration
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

$error = ""; // Initialize error message

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gmail = filter_var($_POST['gmail'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Prepare and execute the SQL statement to fetch the student record
    $stmt = $conn->prepare("SELECT idnumber, fullname, password FROM student_acc WHERE gmail = ?");
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Bind the result to variables
        $stmt->bind_result($idnumber, $fullname, $storedPassword);
        $stmt->fetch();

        // **No password hashing check** (direct comparison)
        if ($password === $storedPassword) {
            // Password is correct, start session and store user data
            $_SESSION['idnumber'] = $idnumber;
            $_SESSION['fullname'] = $fullname;

            // Redirect to the dashboard or the homepage
            header("Location: student_dashboard.php");
            exit;
        } else {
            // Incorrect password
            $error = "Invalid credentials. Please try again.";
        }
    } else {
        // No user found with the given email
        $error = "No account found with that email address.";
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
    <title>Student Login</title>
    <!-- Add Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Add Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            transform: translateY(0);
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo i {
            font-size: 48px;
            color: #1e4d92;
            margin-bottom: 15px;
        }

        h2 {
            text-align: center;
            color: #1e4d92;
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #1e4d92;
            font-size: 18px;
        }

        input[type="email"], 
        input[type="password"] {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border-radius: 12px;
            border: 2px solid #e0e0e0;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        input[type="email"]:focus, 
        input[type="password"]:focus {
            outline: none;
            border-color: #1e4d92;
            box-shadow: 0 0 0 3px rgba(30, 77, 146, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1e4d92, #2196f3);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #2196f3, #1e4d92);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(33, 150, 243, 0.4);
        }

        .error {
            background: rgba(211, 47, 47, 0.1);
            color: #d32f2f;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #d32f2f;
            font-size: 14px;
        }

        .school-info {
            text-align: center;
            margin-top: 30px;
            color: #1e4d92;
            font-size: 14px;
        }

        .divider {
            margin: 30px 0;
            text-align: center;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e0e0e0;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            color: #666;
            position: relative;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>Student Login</h2>
        
        <?php if ($error) { ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" action="">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="gmail" id="gmail" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
            </div>

            <input type="submit" value="Login">
        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <div class="school-info">
            <p><i class="fas fa-school"></i> Your School Name</p>
            <p><i class="fas fa-map-marker-alt"></i> School Location</p>
        </div>
    </div>
</body>
</html>
