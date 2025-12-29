<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];

    // Check if the name matches in the database
    $stmt = $pdo->prepare("SELECT email FROM users WHERE name = ?");
    $stmt->execute([$name]);
    $user = $stmt->fetch();

    if ($user) {
        $success = "Your email is: " . htmlspecialchars($user['email']);
    } else {
        $error = "No account found with the provided name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Recover Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #00f7ff;
            --neon-purple: #bc13fe;
            --dark-bg: #0a0a1f;
            --grid-color: rgba(0, 247, 255, 0.1);
        }
        
        body {
            background: var(--dark-bg);
            min-height: 80vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Add animated background gradients */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(0, 247, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(188, 19, 254, 0.1) 0%, transparent 50%);
            pointer-events: none;
            animation: gradientMove 15s ease infinite;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
        }

        /* Enhanced card styling */
        .card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            position: relative;
            overflow: hidden;
        }

        /* Add holographic effect to card */
        .card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 255, 255, 0.03),
                transparent
            );
            transform: rotate(45deg);
            animation: shimmer 6s linear infinite;
        }

        /* Enhanced form controls */
        .form-control {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 15px;
            color: #fff;
            transition: all 0.3s ease;
            box-shadow: inset 0 0 10px rgba(0, 247, 255, 0.1);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 247, 255, 0.2),
                        inset 0 0 15px rgba(0, 247, 255, 0.2);
        }

        /* Enhanced button styling */
        .btn-primary {
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
            border: none;
            padding: 1rem;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--neon-blue),
                        0 0 40px var(--neon-purple);
        }

        /* Add cyber grid background */
        .cyber-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            opacity: 0.3;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(50px); }
        }

        /* Add rotating logo effect */
        .recover-logo {
            width: 150px;
            height: 150px;
            margin: 0 auto 2rem;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .recover-logo::before,
        .recover-logo::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: var(--neon-blue);
            border-bottom-color: var(--neon-purple);
            animation: rotateLogo 3s linear infinite;
        }

        .recover-logo::after {
            animation-direction: reverse;
            scale: 1.1;
        }

        .recover-logo i {
            font-size: 3.5rem;
            color: var(--neon-blue);
            animation: pulse 2s ease-in-out infinite;
            text-shadow: 0 0 10px var(--neon-blue),
                         0 0 20px var(--neon-blue),
                         0 0 30px var(--neon-blue);
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes rotateLogo {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .card-title {
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 10px var(--neon-blue);
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        a {
            color: var(--neon-blue);
            position: relative;
            text-decoration: none;
        }

        a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--neon-blue);
            transition: width 0.3s ease;
        }

        a:hover::after {
            width: 100%;
        }

        .alert {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: #fff;
            backdrop-filter: blur(10px);
            border-radius: 15px;
        }

        .alert-success {
            box-shadow: 0 0 15px rgba(0, 255, 128, 0.2);
        }

        .alert-danger {
            box-shadow: 0 0 15px rgba(255, 0, 89, 0.2);
        }

        /* Cyber grid background */
        .cyber-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(var(--neon-blue), 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(var(--neon-blue), 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            opacity: 0.3;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="cyber-grid"></div>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="recover-logo">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <h1 class="card-title text-center h3 mb-4">Recover Email</h1>
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label text-muted small">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0">
                                        <i class="fas fa-user" style="color: var(--neon-blue);"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0" 
                                           name="name" 
                                           placeholder="Enter your full name"
                                           required>
                                </div>
                            </div>
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary">
                                    Recover Email
                                </button>
                            </div>
                            <div class="text-center">
                                <a href="users_login.php" class="text-decoration-none small">Back to Login</a>
                            </div>
                        </form>
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success mt-3 text-center small">
                                <?= $success ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger mt-3 text-center small">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
