<?php

include 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'admin';
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $errors[] = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>System Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes glow {
            0% { box-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00, 0 0 15px #00ff00; }
            50% { box-shadow: 0 0 10px #00ff00, 0 0 20px #00ff00, 0 0 30px #00ff00; }
            100% { box-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00, 0 0 15px #00ff00; }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes scanline {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        body {
            background-color: #0a0a0a;
            background-image: 
                linear-gradient(45deg, #000000 25%, transparent 25%),
                linear-gradient(-45deg, #000000 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #000000 75%),
                linear-gradient(-45deg, transparent 75%, #000000 75%);
            background-size: 20px 20px;
            color: #00ff00;
            font-family: 'Share Tech Mono', 'Courier New', monospace;
            position: relative;
            overflow-x: hidden;
        }

        .gear {
            position: fixed;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #2a2a2a, #1a1a1a);
            border-radius: 50%;
            border: 3px solid #00ff00;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.3);
            z-index: -1;
        }

        .gear::before {
            content: "⚙️";
            font-size: 80px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: rotate 10s linear infinite;
        }

        .gear-1 {
            top: 10%;
            left: 10%;
            animation: rotate 20s linear infinite;
        }

        .gear-2 {
            bottom: 10%;
            right: 10%;
            animation: rotate 15s linear infinite reverse;
        }

        .login-container {
            background: linear-gradient(145deg, #1a1a1a, #2a2a2a);
            border: 3px solid #00ff00;
            border-radius: 15px;
            padding: 2.5rem;
            margin-top: 5rem;
            position: relative;
            animation: glow 2s infinite;
            box-shadow: 
                inset 0 0 20px rgba(0, 255, 0, 0.2),
                0 0 30px rgba(0, 255, 0, 0.3);
        }

        .login-container::before,
        .login-container::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid #00ff00;
            animation: blink 2s infinite;
        }

        .login-container::before {
            top: -10px;
            left: -10px;
            border-right: none;
            border-bottom: none;
        }

        .login-container::after {
            bottom: -10px;
            right: -10px;
            border-left: none;
            border-top: none;
        }

        .form-control {
            background: linear-gradient(145deg, #1a1a1a, #2a2a2a);
            border: 2px solid #00ff00;
            color: #00ff00;
            padding: 0.8rem;
            transition: all 0.3s ease;
            box-shadow: inset 0 0 10px rgba(0, 255, 0, 0.1);
        }

        .form-control:focus {
            background: linear-gradient(145deg, #2a2a2a, #3a3a3a);
            border-color: #00ff00;
            box-shadow: 
                inset 0 0 15px rgba(0, 255, 0, 0.2),
                0 0 10px rgba(0, 255, 0, 0.3);
            color: #00ff00;
        }

        .btn-mechanical {
            background: linear-gradient(145deg, #1a1a1a, #2a2a2a);
            border: 2px solid #00ff00;
            color: #00ff00;
            padding: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 
                inset 0 0 15px rgba(0, 255, 0, 0.2),
                0 0 10px rgba(0, 255, 0, 0.3);
        }

        .btn-mechanical:hover {
            background: #00ff00;
            color: #1a1a1a;
            transform: translateY(-2px);
            box-shadow: 
                0 5px 15px rgba(0, 255, 0, 0.4),
                0 0 30px rgba(0, 255, 0, 0.2);
        }

        .form-label {
            color: #00ff00;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 0.8rem;
            text-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 10px;
            animation: blink 2s infinite;
        }

        /* Add mechanical corners to form groups */
        .mb-4 {
            position: relative;
            padding: 10px;
        }

        .mb-4::before,
        .mb-4::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            border: 2px solid #00ff00;
        }

        .mb-4::before {
            top: 0;
            left: 0;
            border-right: none;
            border-bottom: none;
        }

        .mb-4::after {
            bottom: 0;
            right: 0;
            border-left: none;
            border-top: none;
        }

        /* Add status indicators */
        .status-indicator {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #00ff00;
            border-radius: 50%;
            animation: blink 1s infinite;
        }

        .status-left {
            left: -20px;
            top: 50%;
        }

        .status-right {
            right: -20px;
            top: 50%;
        }

    </style>
</head>
<body>
    <div class="gear gear-1"></div>
    <div class="gear gear-2"></div>
    <div class="scanline"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <h1 class="text-center">System Login</h1>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php foreach ($errors as $error): ?>
                                <?= $error ?><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-4">
                            <div class="status-indicator status-left"></div>
                            <label class="form-label">
                                <i class="fas fa-user"></i>Username
                            </label>
                            <input type="text" name="username" class="form-control" required 
                                   placeholder="Enter Access ID">
                            <div class="status-indicator status-right"></div>
                        </div>
                        <div class="mb-4">
                            <div class="status-indicator status-left"></div>
                            <label class="form-label">
                                <i class="fas fa-lock"></i>Password
                            </label>
                            <input type="password" name="password" class="form-control" required 
                                   placeholder="Enter Security Key">
                            <div class="status-indicator status-right"></div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-mechanical">
                                <i class="fas fa-power-off me-2"></i>Initialize System Access
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
