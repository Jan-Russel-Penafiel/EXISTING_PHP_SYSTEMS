<?php
session_start();

// Simple admin credentials (you should use proper authentication)
$admin_username = "admin";
$admin_password = "admin123"; // Use proper password hashing in production

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome Back! - Visitor Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fff5e6 0%, #ffecd9 100%);
            font-family: 'Quicksand', 'Segoe UI', sans-serif;
            color: #5c4033;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-container {
            max-width: 420px;
            width: 90%;
            margin: 20px;
            padding: 40px;
            border: none;
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 32px rgba(156, 114, 72, 0.15);
            text-align: center;
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(156, 114, 72, 0.2);
        }
        .login-container h2 {
            color: #8b5e3c;
            margin-bottom: 25px;
            font-size: 32px;
            font-weight: 600;
        }
        .welcome-message {
            color: #6b4423;
            margin-bottom: 30px;
            font-size: 16px;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 25px;
            text-align: left;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #6b4423;
            font-weight: 500;
        }
        .form-group input {
            width: 92%;
            padding: 14px;
            border: 2px solid #e6ccb3;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: 'Quicksand', sans-serif;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
        }
        .form-group input:focus {
            outline: none;
            border-color: #8b5e3c;
            box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.1);
        }
        .form-group input::placeholder {
            color: #bfa288;
        }
        button {
            background: linear-gradient(135deg, #8b5e3c 0%, #6b4423 100%);
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Quicksand', sans-serif;
            width: 100%;
            max-width: 200px;
            position: relative;
            overflow: hidden;
        }
        button:hover {
            background: linear-gradient(135deg, #6b4423 0%, #523219 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(107, 68, 35, 0.2);
        }
        button:active {
            transform: translateY(0);
        }
        .error {
            color: #d35400;
            margin-bottom: 20px;
            padding: 12px;
            background-color: #fff0e6;
            border-radius: 12px;
            border-left: 4px solid #d35400;
            font-size: 14px;
        }
        .welcome-icon {
            font-size: 60px;
            margin-bottom: 20px;
            animation: wave 2s infinite;
            display: inline-block;
        }
        @keyframes wave {
            0% { transform: rotate(0deg); }
            10% { transform: rotate(14deg); }
            20% { transform: rotate(-8deg); }
            30% { transform: rotate(14deg); }
            40% { transform: rotate(-4deg); }
            50% { transform: rotate(10deg); }
            60% { transform: rotate(0deg); }
            100% { transform: rotate(0deg); }
        }
        .decoration {
            position: fixed;
            font-size: 120px;
            opacity: 0.1;
            z-index: -1;
            color: #8b5e3c;
        }
        .decoration.top-left { top: 20px; left: 20px; }
        .decoration.bottom-right { bottom: 20px; right: 20px; }
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ffd700, #ff6b6b, #4ecdc4, #ffd700);
            background-size: 300% 100%;
            animation: gradientBorder 6s linear infinite;
        }

        @keyframes gradientBorder {
            0% { background-position: 0% 0%; }
            100% { background-position: 300% 0%; }
        }

        .brand-name {
            font-family: 'Pacifico', cursive;
            color: #8b5e3c;
            font-size: 20px;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .floating-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .floating-element {
            position: absolute;
            animation: float 15s infinite linear;
            opacity: 0.1;
            color: #8b5e3c;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(20px, 20px) rotate(180deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        button::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        .success-checkmark {
            display: none;
            color: #4ecdc4;
            font-size: 24px;
            margin-left: 10px;
            animation: popIn 0.5s ease-out;
        }

        @keyframes popIn {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #bfa288;
            transition: color 0.3s ease;
        }

        .form-group:focus-within .input-icon {
            color: #8b5e3c;
        }

        .time-greeting {
            font-size: 14px;
            color: #6b4423;
            margin-bottom: 10px;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <span class="floating-element" style="top: 10%; left: 10%;">🌸</span>
        <span class="floating-element" style="top: 30%; right: 20%;">🍂</span>
        <span class="floating-element" style="bottom: 15%; left: 25%;">🌿</span>
        <span class="floating-element" style="bottom: 30%; right: 10%;">🌺</span>
    </div>
    
    <div class="login-container">
        <div class="brand-name">Visitor Connect</div>
        <div class="welcome-icon">👋</div>
        <h2>Welcome Back!</h2>
        <div class="time-greeting">
            <script>
                const hour = new Date().getHours();
                const greeting = hour < 12 ? "Good morning" : 
                               hour < 18 ? "Good afternoon" : 
                               "Good evening";
                document.write(`${greeting}! It's great to see you.`);
            </script>
        </div>
        <p class="welcome-message">We're so happy to see you again. Please sign in to continue managing your visitors.</p>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required 
                       placeholder="Enter your username">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required 
                       placeholder="Enter your password">
            </div>
            <button type="submit">Sign In<span class="success-checkmark">✓</span></button>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = this.querySelector('button');
            button.style.width = button.offsetWidth + 'px';
            button.innerHTML = 'Signing In...';
            setTimeout(() => {
                button.innerHTML = 'Sign In<span class="success-checkmark" style="display:inline;">✓</span>';
            }, 1000);
        });
    </script>
</body>
</html> 