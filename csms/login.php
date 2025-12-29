<?php
// Start session
session_start();

// Database connection
$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // SQL query to fetch user data
    $sql = "SELECT * FROM customer WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Successful login, start session
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        echo "Login successful! Welcome, $email.";
        // Redirect to a logged-in page (e.g., dashboard.php)
        header("Location: menu.php");
        exit;
    } else {
        $error_message = "Invalid email or password.";
    }

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Copy relevant animations from signup.php */
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes floatIcon {
            0% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0); }
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)),
                        url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 10px;
            overflow: hidden;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 20px;
            width: 100%;
            max-width: 350px;
            position: relative;
            backdrop-filter: blur(10px);
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
            margin-bottom: 20px;
        }

        .logo-container img {
            width: 60px;
            height: auto;
            animation: floatIcon 3s ease-in-out infinite;
        }

        h2 {
            color: #8B4513;
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .input-container {
            position: relative;
            margin-bottom: 15px;
        }

        .input-container input {
            width: 83%;
            padding: 10px 15px 10px 40px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            background: #f8f9fa;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .input-container i {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: #8B4513;
            left: 15px;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .submit-btn {
            width: 100%;
            padding: 10px;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            background: linear-gradient(45deg, #8B4513, #D4AF37, #8B4513);
            background-size: 200% 200%;
            animation: gradientFlow 6s linear infinite;
            border-radius: 12px;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(139, 69, 19, 0.3);
            letter-spacing: 2px;
        }

        .form-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .form-footer a {
            color: #8B4513;
            text-decoration: none;
            font-weight: 500;
        }

        .food-icon {
            position: absolute;
            font-size: 16px;
            opacity: 0.1;
            pointer-events: none;
        }

        .icon-1 { top: 10%; left: 10%; animation: floatIcon 4s ease-in-out infinite; }
        .icon-2 { top: 20%; right: 15%; animation: floatIcon 5s ease-in-out infinite; }
        .icon-3 { bottom: 15%; left: 15%; animation: floatIcon 4.5s ease-in-out infinite; }
        .icon-4 { bottom: 20%; right: 10%; animation: floatIcon 3.5s ease-in-out infinite; }

        .error-message {
            background: #ffe6e6;
            color: #d63031;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="food-icon icon-1">🍽️</div>
    <div class="food-icon icon-2">👨‍🍳</div>
    <div class="food-icon icon-3">🍷</div>
    <div class="food-icon icon-4">🍴</div>
    
    <div class="logo-container">
        <img src="https://cdn-icons-png.flaticon.com/512/4080/4080032.png" alt="Catering Logo">
    </div>
    <h2>Welcome Back</h2>

    <form action="login.php" method="POST">
        <div class="input-container">
            <i class="fas fa-envelope"></i>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
        </div>

        <div class="input-container">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>

        <button type="submit" class="submit-btn">Login</button>
    </form>

    <?php if (!empty($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="form-footer">
        <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
    </div>
</div>

</body>
</html>
