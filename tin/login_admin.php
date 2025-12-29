<?php
session_start();
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";  // Change this to your database username
$password = "0922";  // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUsername = $_POST['username'];
    $inputPassword = $_POST['password'];

    // Prepare the SQL query to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $inputUsername, $inputPassword);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a matching user is found
    if ($result->num_rows > 0) {
        $_SESSION['username'] = $inputUsername;
        header("Location: admin_dashboard.php"); // Redirect to a dashboard or homepage
        exit();
    } else {
        $error = "Invalid username or password";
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
    <title>School Admin Login</title>
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #c5cae9;
            --accent-color: #304ffe;
            --background-pattern: #f5f6fa;
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: var(--background-pattern);
            background-image: 
                linear-gradient(45deg, #ffffff 25%, transparent 25%),
                linear-gradient(-45deg, #ffffff 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #ffffff 75%),
                linear-gradient(-45deg, transparent 75%, #ffffff 75%);
            background-size: 20px 20px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, rgba(26, 35, 126, 0.1) 0%, rgba(255, 255, 255, 0.7) 100%);
            padding: 20px;
            box-sizing: border-box;
        }

        .login-box {
            background-color: white;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            width: 400px;
            text-align: center;
            position: relative;
            border-top: 5px solid var(--primary-color);
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 80px;
            background-color: white;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .login-box::after {
            content: '🎓';
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 35px;
        }

        h2 {
            color: var(--primary-color);
            margin: 20px 0 30px;
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 10px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
            border-radius: 2px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        label {
            font-size: 14px;
            color: #424242;
            margin-bottom: 8px;
            display: block;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 15px;
            padding-left: 45px;
            margin: 8px 0;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background-color: #f8f9fa;
        }

        .input-group::before {
            position: absolute;
            left: 15px;
            bottom: 23px;
            font-size: 18px;
            color: #666;
        }

        .input-group.username::before {
            content: '👤';
        }

        .input-group.password::before {
            content: '🔒';
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 10px rgba(48, 79, 254, 0.15);
            background-color: white;
        }

        input[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(48, 79, 254, 0.3);
        }

        p.error {
            color: #d32f2f;
            font-size: 14px;
            background-color: #ffebee;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #d32f2f;
        }

        .footer-text {
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>School Admin Login</h2>
            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
            <form method="POST" action="login_admin.php">
                <div class="input-group username">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>
                
                <div class="input-group password">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                
                <input type="submit" value="Login">
                <p class="footer-text">Please enter your credentials to access the admin dashboard</p>
            </form>
        </div>
    </div>

</body>
</html>
