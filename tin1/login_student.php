<?php
session_start();  // Start session to store user login state

// Database configuration
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "";   // Change this to your database password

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
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 88%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="email"], input[type="password"] {
            width: 92%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin: 20px 0;
        }
        .message p {
            font-size: 18px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Login</h2>
        <?php if ($error) { echo "<div class='message error'><p>$error</p></div>"; } ?>

        <!-- Login Form -->
        <form method="POST" action="">
            <label for="gmail">Email (Gmail):</label>
            <input type="email" name="gmail" id="gmail" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
