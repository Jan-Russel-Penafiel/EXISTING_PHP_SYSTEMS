<?php
// Start the session
session_start();

// Initialize variables
$username = 'admin';
$password = '0922'; // Predefined password
$message = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the submitted username and password
    $input_username = $_POST['GmailAccount'];
    $input_password = $_POST['password'];

    // Check if the input matches the predefined values
    if ($input_username === $username && $input_password === $password) {
        // Password is correct, set session variable and redirect
        $_SESSION['GmailAccount'] = $username;
        header("Location: admin.php"); // Change this to your dashboard page
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
         body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */

            font-size: 18px; /* Adjust to suit the design */
            background-image: url(image6.jpeg);
            background-repeat: no-repeat;
    background-size: 100% 100%;
    background-attachment: fixed;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-direction: column; 
            height: 100vh; 
            margin: 0; 

        }

        .container {
            background: lightblue;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        h2 {
            text-align: center;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        input[type="text"],
        input[type="password"] {
            width: 93%;
            padding: 10px;
            margin: 5px 0 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Fira Code', monospace;
        }

        input[type="submit"] {
            background: #35424a;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background: #3a474f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>ADMIN LOGIN</h2>
        <?php if ($message): ?>
            <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="GmailAccount" placeholder="GmailAccount" required value="<?php echo htmlspecialchars($username); ?>" readonly>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
