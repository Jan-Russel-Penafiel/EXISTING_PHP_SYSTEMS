<?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // SQL query to insert user data
    $sql = "INSERT INTO customer (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to menu.php after successful signup
        header("Location: login.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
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
    <title>Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Improved animations and transitions */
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

        .signup-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 20px;
            width: 100%;
            max-width: 350px;
            position: relative;
            backdrop-filter: blur(10px);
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
            background: #f8f9fa;
            font-size: 14px;
        }

        .input-container i {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: #8B4513;
            left: 15px;
            font-size: 14px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 15px;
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

        /* Add these new styles */
        .error-message, .success-message {
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
            font-weight: 500;
        }

        .error-message {
            background: #ffe6e6;
            color: #d63031;
            border: 1px solid #fab1a0;
        }

        .success-message {
            background: #e6ffe6;
            color: #00b894;
            border: 1px solid #55efc4;
        }

        /* Add social proof section */
        .social-proof {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .social-proof p {
            color: #666;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .rating {
            color: #ffd700;
            font-size: 16px;
            margin-bottom: 10px;
        }

        /* Enhanced Logo Section */
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
            position: relative;
        }

        .logo-container img {
            width: 60px;
            height: auto;
            transition: transform 0.3s ease;
            animation: floatIcon 3s ease-in-out infinite;
        }

        .logo-container::before,
        .logo-container::after {
            animation: floatIcon 3s ease-in-out infinite;
            opacity: 0.8;
        }

        /* Improved Input Fields */
        .input-container input {
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .input-container input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.15);
            border-color: #D4AF37;
        }

        .input-container i {
            font-size: 18px;
            left: 10px;
            transition: all 0.3s ease;
        }

        .input-container:hover i {
            transform: translateY(-50%) scale(1.1);
            color: #D4AF37;
        }

        /* Enhanced Submit Button */
        input[type="submit"] {
            background: linear-gradient(45deg, #8B4513, #D4AF37, #8B4513);
            background-size: 200% 200%;
            animation: gradientFlow 6s linear infinite;
            border-radius: 12px;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
        }

        input[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(139, 69, 19, 0.3);
            letter-spacing: 2px;
        }

        /* Decorative Elements */
        .decorative-corner {
            transition: all 0.3s ease;
        }

        .signup-container:hover .decorative-corner {
            border-color: #D4AF37;
            opacity: 0.8;
        }

        /* New Food-themed Background Elements */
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
    </style>
</head>
<body>

<div class="signup-container">
    <div class="food-icon icon-1">🍽️</div>
    <div class="food-icon icon-2">👨‍🍳</div>
    <div class="food-icon icon-3">🍷</div>
    <div class="food-icon icon-4">🍴</div>
    <div class="decorative-corner top-left"></div>
    <div class="decorative-corner top-right"></div>
    <div class="decorative-corner bottom-left"></div>
    <div class="decorative-corner bottom-right"></div>
    <div class="logo-container">
        <img src="https://cdn-icons-png.flaticon.com/512/4080/4080032.png" alt="Catering Logo">
    </div>
    <h2>Create Your Account</h2>

    <form action="signup.php" method="POST">
        <div class="input-container">
            <i class="fas fa-user"></i>
            <input type="text" id="username" name="username" required placeholder="Enter your username">
        </div>

        <div class="input-container">
            <i class="fas fa-envelope"></i>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
        </div>

        <div class="input-container">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>

        <input type="submit" value="Sign Up">
    </form>

    <div class="form-footer">
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>

    <!-- Add an error or success message if needed -->
    <?php if (isset($error)): ?>
        <div class="error-message"><?= $error ?></div>
    <?php endif; ?>
    <?php if (isset($success)): ?>
        <div class="success-message"><?= $success ?></div>
    <?php endif; ?>

    <div class="social-proof">
        <div class="rating">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Join over 10,000+ satisfied customers</p>
        <p>⚡ Quick signup • 🔒 Secure • 💫 Premium experience</p>
    </div>
</div>

</body>
</html>
