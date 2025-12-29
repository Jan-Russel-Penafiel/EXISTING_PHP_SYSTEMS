<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = "Username already exists";
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            
            try {
                $stmt->execute([$username, $email, $hashed_password]);
                $_SESSION['success'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();
            } catch(PDOException $e) {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #722F37;
            --secondary-color: #B8860B;
            --accent-color: #D4AF37;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('assets/images/church-background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            font-family: 'Lato', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cinzel', serif;
        }

        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.97);
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 3px solid var(--accent-color);
        }

        .card-body {
            padding: 2rem;
        }

        .cross-icon {
            font-size: 2.5rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
            display: inline-block;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 0.8rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(114, 47, 55, 0.15);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000);
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #8B0000, var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(114, 47, 55, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: var(--primary-color);
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }

        .divider::before {
            margin-right: .5rem;
        }

        .divider::after {
            margin-left: .5rem;
        }

        .scripture-quote {
            font-style: italic;
            text-align: center;
            color: #666;
            margin: 1.5rem 0;
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            background: rgba(216, 175, 55, 0.1);
        }

        a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
        }

        .stained-glass-border {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 200px;
            background: linear-gradient(120deg, 
                rgba(114, 47, 55, 0.2) 0%,
                rgba(184, 134, 11, 0.2) 30%,
                rgba(212, 175, 55, 0.2) 60%,
                rgba(114, 47, 55, 0.2) 100%);
            clip-path: polygon(0 0, 100% 0, 90% 100%, 10% 100%);
            z-index: -1;
        }

        .form-floating {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-floating input {
            height: calc(3.5rem + 2px);
            padding: 1rem 0.75rem;
        }

        .form-floating label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 1rem 0.75rem;
            pointer-events: none;
            transform-origin: 0 0;
            transition: opacity .1s ease-in-out,transform .1s ease-in-out;
        }

        .form-floating input:focus ~ label,
        .form-floating input:not(:placeholder-shown) ~ label {
            transform: scale(.85) translateY(-0.5rem);
            background: white;
            padding: 0 0.5rem;
            color: var(--primary-color);
        }

        .daily-verse {
            background: rgba(216, 175, 55, 0.05);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .daily-verse::before {
            content: '"';
            font-size: 4rem;
            font-family: 'Cinzel', serif;
            color: var(--accent-color);
            position: absolute;
            top: -1rem;
            left: 1rem;
            opacity: 0.3;
        }

        .verse-text {
            font-style: italic;
            color: #555;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .verse-reference {
            color: var(--primary-color);
            font-weight: 600;
            text-align: right;
            font-size: 0.9rem;
        }

        .social-login {
            margin-top: 2rem;
        }

        .social-btn {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .social-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }

        .social-btn i {
            margin-right: 0.5rem;
        }

        .password-requirements {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
            padding-left: 1rem;
        }

        .password-requirements ul {
            list-style-type: none;
            padding-left: 0;
        }

        .password-requirements li::before {
            content: "•";
            color: var(--accent-color);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .animated-cross {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .card-footer {
            background: rgba(114, 47, 55, 0.03);
            border-top: 1px solid rgba(114, 47, 55, 0.1);
            padding: 1.5rem;
            text-align: center;
        }

        .terms-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="stained-glass-border"></div>
                    <div class="card-header">
                        <i class="fas fa-cross cross-icon"></i>
                        <h3>Join Our Church Family</h3>
                        <p class="mb-0 mt-2">Welcome to God's House</p>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <div class="daily-verse">
                            <p class="verse-text">"I can do all things through Christ who strengthens me."</p>
                            <p class="verse-reference">Philippians 4:13</p>
                        </div>

                        <form method="POST">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" placeholder=" " required>
                                <label for="username"><i class="fas fa-user me-2"></i>Username</label>
                            </div>
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                                <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
                            </div>
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                                <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                            </div>
                            <div class="form-floating">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder=" " required>
                                <label for="confirm_password"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                            </div>

                            <div class="password-requirements">
                                <ul>
                                    <li>At least 8 characters long</li>
                                    <li>Contains uppercase & lowercase letters</li>
                                    <li>Includes numbers and special characters</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-4">
                                <i class="fas fa-dove me-2 animated-cross"></i>Begin Your Spiritual Journey
                            </button>
                        </form>

                        <div class="divider">
                            <span>or continue with</span>
                        </div>

                        <div class="social-login">
                            <button class="social-btn">
                                <i class="fab fa-google"></i>Sign up with Google
                            </button>
                            <button class="social-btn">
                                <i class="fab fa-facebook"></i>Sign up with Facebook
                            </button>
                        </div>
                    </div>

                    <div class="card-footer">
                        <p class="mb-0">Already a member? <a href="login.php">Sign in here</a></p>
                        <p class="terms-text">
                            By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</body>
</html> 