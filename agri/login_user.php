<?php
require 'config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = ($_POST['password']); // Hash the password

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: products.php");
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Management - Login</title>
    <!-- Include Bootstrap CSS and Font Awesome -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Roboto', sans-serif;
            overflow: hidden;
        }
        .login-container {
            max-width: 450px;
            margin: 80px auto;
            padding: 35px;
            background-color: rgba(255, 255, 255, 0.97);
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)),
                url("data:image/svg+xml,%3Csvg width='52' height='26' viewBox='0 0 52 26' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%233b6e48' fill-opacity='0.1'%3E%3Cpath d='M10 10c0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6h2c0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4v2c-3.314 0-6-2.686-6-6 0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6zm25.464-1.95l8.486 8.486-1.414 1.414-8.486-8.486 1.414-1.414z' /%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border: 3px solid #3b6e48;
            position: relative;
            overflow: hidden;
        }
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #3b6e48, #7cb342, #3b6e48);
        }
        .login-header {
            text-align: center;
            margin-bottom: 35px;
            color: #2c5530;
        }
        .login-header i {
            font-size: 60px;
            color: #3b6e48;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        .login-header h1 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        .form-control {
            border: 2px solid #3b6e48;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #2c5530;
            box-shadow: 0 0 0 0.2rem rgba(59, 110, 72, 0.25);
            transform: translateY(-2px);
        }
        .btn-farm {
            background: linear-gradient(135deg, #3b6e48, #4a7c59);
            border: none;
            padding: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .btn-farm:hover {
            background: linear-gradient(135deg, #2c5530, #3b6e48);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .input-group-text {
            background: linear-gradient(135deg, #3b6e48, #4a7c59);
            border: 2px solid #3b6e48;
            color: white;
            padding: 0 20px;
            border-radius: 12px 0 0 12px;
        }
        .alert {
            border-radius: 12px;
            padding: 15px;
            border-left: 5px solid #dc3545;
            background-color: rgba(220, 53, 69, 0.1);
        }
        /* Add new decorative elements */
        .corner-decoration {
            position: absolute;
            font-size: 24px;
            color: #3b6e48;
            opacity: 0.2;
        }
        .top-left { top: 10px; left: 10px; }
        .top-right { top: 10px; right: 10px; }
        .bottom-left { bottom: 10px; left: 10px; }
        .bottom-right { bottom: 10px; right: 10px; }
        /* Animated growing vine decoration */
        .login-container::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%233b6e48' opacity='0.1'%3E%3Cpath d='M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'/%3E%3C/svg%3E");
            animation: grow 15s infinite linear;
            opacity: 0.1;
            z-index: 0;
        }
        /* Season indicator */
        .season-indicator {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 14px;
            color: #3b6e48;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        /* Enhanced input groups */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        .input-group-text {
            background: linear-gradient(135deg, #3b6e48, #4a7c59);
            border: none;
            padding: 0 25px;
            border-radius: 12px 0 0 12px;
            position: relative;
            overflow: hidden;
        }
        .input-group-text::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: linear-gradient(45deg, transparent 0%, rgba(255,255,255,0.1) 50%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }
        .input-group:hover .input-group-text::after {
            transform: translateX(100%);
        }
        /* Animated button */
        .btn-farm {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #3b6e48, #4a7c59);
            border: none;
            padding: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .btn-farm::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                120deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: 0.5s;
        }
        .btn-farm:hover::before {
            left: 100%;
        }
        /* Animations */
        @keyframes grow {
            0% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }
        /* Weather animation in header */
        .weather-icon {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 20px;
            color: #3b6e48;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }
        /* Enhanced corner decorations */
        .corner-decoration {
            position: absolute;
            font-size: 28px;
            color: #3b6e48;
            opacity: 0.15;
            transition: all 0.3s ease;
        }
        .corner-decoration:hover {
            opacity: 0.4;
            transform: scale(1.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <!-- Add decorative corners -->
            <i class="fas fa-leaf corner-decoration top-left"></i>
            <i class="fas fa-seedling corner-decoration top-right"></i>
            <i class="fas fa-wheat corner-decoration bottom-left"></i>
            <i class="fas fa-tree corner-decoration bottom-right"></i>
            
            <div class="login-header">
                <i class="fas fa-tractor"></i>
                <h1>Agricultural Products Management</h1>
                <p class="text-muted">Welcome to your agricultural dashboard</p>
            </div>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
                </div>
                <div class="input-group mb-4">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-farm btn-block">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </button>
            </form>
        </div>
    </div>
    <!-- Include Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Set current season
        function getCurrentSeason() {
            const month = new Date().getMonth();
            const seasons = {
                0: 'Winter', 1: 'Winter', 2: 'Spring',
                3: 'Spring', 4: 'Spring', 5: 'Summer',
                6: 'Summer', 7: 'Summer', 8: 'Fall',
                9: 'Fall', 10: 'Fall', 11: 'Winter'
            };
            document.getElementById('current-season').textContent = seasons[month];
        }
        getCurrentSeason();
    </script>
</body>
</html>
