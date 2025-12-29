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

// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    // Check if all required fields are provided
    if (empty($username) || empty($password)) {
        echo "Username and password are required.";
        exit;
    }

    // Check if the user exists
    try {
        $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo "Invalid username or password.";
            exit;
        }

        // Directly compare the password (plain-text)
        if ($password === $user['password']) {
            // Start session and store user data
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];

            // Redirect based on the user role
            if ($user['role'] === 'manager') {
                header("Location: admin_dashboard.php"); // Manager page
            } else {
                header("Location: dashboard.php"); // Employee page
            }
            exit;
        } else {
            echo "Invalid username or password.";
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - 7-Eleven</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #008161 0%, #004c39 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.98);
            padding: 3.5rem;
            border-radius: 20px;
            border: none;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.25),
                0 0 0 3px rgba(255, 122, 0, 0.5),
                0 0 0 6px rgba(0, 129, 97, 0.3);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 500px;
            position: relative;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-container img {
            max-width: 150px;
            height: auto;
        }

        h2 {
            font-size: 2.2rem;
            color: #008161;
            margin-bottom: 2rem;
            text-align: center;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
        }

        h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #FF7A00;
            margin: 0.5rem auto;
            border-radius: 2px;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0.5;
            z-index: 1;
        }

        .input-group.username::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23008161' viewBox='0 0 24 24'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E");
        }

        .input-group.password::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23008161' viewBox='0 0 24 24'%3E%3Cpath d='M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z'/%3E%3C/svg%3E");
        }

        input {
            width: 100%;
            padding: 1rem 1rem 1rem 45px;
            border: 2px solid #e1e1e1;
            border-radius: 12px;
            font-size: 1rem;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #008161;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 129, 97, 0.1);
            outline: none;
        }

        button {
            background: linear-gradient(135deg, #008161 0%, #004c39 100%);
            color: white;
            padding: 1.2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            width: 100%;
            margin-top: 1rem;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 129, 97, 0.2);
        }

        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }

        a {
            color: #008161;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        a::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: #FF7A00;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        a:hover::after {
            transform: scaleX(1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/40/7-eleven_logo.svg/200px-7-eleven_logo.svg.png" 
                 alt="7-Eleven Logo">
        </div>
        <h2>Welcome Back</h2>
        <form method="POST" action="login.php">
            <div class="input-group username">
                <input type="text" id="username" name="username" placeholder="Enter username" required>
            </div>

            <div class="input-group password">
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="signup-link">
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
        </div>
    </div>
</body>
</html>
