<?php
// File: parent_login.php

session_start();

// Database connection details
$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "sgrs";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $parentEmail = $_POST['ParentEmail'];
    $parentPassword = $_POST['ParentPassword']; // Use plain text password (no hashing)

    // Verify parent's credentials
    $stmt = $conn->prepare("SELECT id, FirstName, LastName FROM parents WHERE Email = ? AND Password = ?");
    $stmt->bind_param("ss", $parentEmail, $parentPassword);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Successful login
        $parent = $result->fetch_assoc();
        $_SESSION['ParentID'] = $parent['id'];
        $_SESSION['ParentName'] = $parent['FirstName'] . ' ' . $parent['LastName'];

        // Redirect to parent dashboard or another page
        header("Location: parent_dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password.";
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
    <title>Parent Login</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .page-header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.2em;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .page-header .motto {
            font-style: italic;
            margin: 10px 0;
            opacity: 0.9;
        }

        .login-container {
            width: 100%;
            max-width: 500px;
            background-color: var(--light-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            position: relative;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(197, 165, 114, 0.2);
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, var(--accent-color), var(--primary-color));
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.5em;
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

        input[type="email"], 
        input[type="password"] {
            width: 86%;
            padding: 14px 18px 14px 45px;
            border-radius: 8px;
            border: 2px solid rgba(197, 165, 114, 0.3);
            font-size: 1em;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.9);
        }

        input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 12px rgba(26, 35, 126, 0.15);
            outline: none;
        }

        .submit-button {
            width: 100%;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1.2em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 20px;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 35, 126, 0.3);
        }

        .error-message {
            background-color: rgba(255, 0, 0, 0.1);
            color: #d32f2f;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid rgba(211, 47, 47, 0.3);
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: var(--primary-color);
        }

        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>University Name</h1>
        <p class="motto">Illuminating Minds, Shaping Futures</p>
    </div>

    <div class="login-container">
        <h2>Parent Login</h2>
        
        <?php if (!empty($message)) { ?>
            <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <form method="post" action="">
            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" id="ParentEmail" name="ParentEmail" placeholder="Email Address" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="ParentPassword" name="ParentPassword" placeholder="Password" required>
            </div>

            <button type="submit" class="submit-button">
                Login <i class="fas fa-sign-in-alt"></i>
            </button>
        </form>
        <div class="signup-link">
            <p>Don't have an account? <a href="parent_signup.php">Register here</a></p>
        </div>
    </div>
</body>
</html>
