<?php
include 'db.php';

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_POST['email'];
    $access_code = $_POST['access_code'];
    
    // Validate access code (you should replace this with your actual access code)
    $valid_access_code = "CHICKEN2024"; // Store this securely in configuration
    
    if ($access_code !== $valid_access_code) {
        $error = "Invalid access code";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if name already exists
        $check_sql = "SELECT id FROM employees WHERE name = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Name already exists";
        } else {
            // Hash password in production
            $sql = "INSERT INTO employees (name, password, email) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $password, $email);
            
            if ($stmt->execute()) {
                $_SESSION['signup_success'] = true;
                header('Location: login_employee.php');
                exit();
            } else {
                $error = "Registration failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Russel's Chicken Delights - Staff Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
            :root {
            --primary-color: #E4002B;
            --secondary-color: #FFB800;
            --accent-color: #FFF9E6;
            --text-dark: #4A4A4A;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)),
                        url('https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?ixlib=rb-1.2.1&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        .card {
            border: none;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-color) 30%, var(--secondary-color) 70%);
        }
        
        .card-body {
            padding: 3.5rem;
        }
        
        .card-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .brand-logo {
            width: 150px;
            height: 150px;
            margin-bottom: 35px;
            border-radius: 50%;
            padding: 0;
            border: 4px solid var(--secondary-color);
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .brand-logo:hover {
            transform: scale(1.05);
        }
        
        .login-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 30px;
            font-weight: 300;
        }
        
        .form-control {
            border-radius: 15px;
            padding: 18px 25px;
            background: var(--accent-color);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
        }
        
        .input-group {
            margin-bottom: 2rem;
        }
        
        .input-group-text {
            border-radius: 15px 0 0 15px;
            background: var(--accent-color);
            border: none;
            padding: 0 25px;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 18px 35px;
            border-radius: 18px;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(211, 84, 0, 0.3);
        }
        
        .footer-links {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }
        
        .footer-links a {
            color: #666;
            text-decoration: none;
            margin: 0 15px;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 12px;
        }
        
        .footer-links a:hover {
            background: var(--accent-color);
            color: var(--primary-color);
        }
        
        .footer-links i {
            margin-right: 5px;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px;
            margin-top: 20px;
        }
        
        .page-decoration {
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--secondary-color) 0%, transparent 70%);
            opacity: 0.1;
            pointer-events: none;
            animation: float 6s ease-in-out infinite;
        }
        
        .decoration-1 { top: -250px; left: -250px; }
        .decoration-2 { bottom: -250px; right: -250px; }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 2.5rem 1.5rem;
            }
            .footer-links a {
                display: block;
                margin: 10px 0;
            }
            .card-title {
                font-size: 2.3rem;
            }
            .brand-logo {
                width: 150px;
                height: 150px;
            }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .password-requirements {
            font-size: 0.85rem;
            color: #666;
            margin-top: 10px;
            text-align: left;
            padding-left: 15px;
        }

        .password-requirements ul {
            list-style-type: none;
            padding-left: 0;
        }

        .password-requirements li {
            margin-bottom: 5px;
        }

        .password-requirements i {
            margin-right: 5px;
            font-size: 0.8rem;
        }

        .back-to-login {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .back-to-login:hover {
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <div class="page-decoration decoration-1"></div>
    <div class="page-decoration decoration-2"></div>
    
    <a href="login.php" class="back-to-login">
        <i class="fas fa-arrow-left me-2"></i>Back to Login
    </a>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="chicken.jpg" 
                             alt="Russel's Chicken Delights" 
                             class="brand-logo">
                        <h3 class="card-title">Staff Registration</h3>
                        <p class="login-subtitle">Create Your Production Portal Account</p>
                        
                        <form method="POST">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-control" 
                                       placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="Enter work email" required>
                            </div>
                            
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" 
                                       placeholder="Choose password" required>
                            </div>
                            
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="confirm_password" class="form-control" 
                                       placeholder="Confirm password" required>
                            </div>
                            
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="text" name="access_code" class="form-control" 
                                       placeholder="Enter access code" required>
                            </div>
                            
                            <div class="password-requirements">
                                <ul>
                                    <li><i class="fas fa-check-circle"></i>At least 8 characters</li>
                                    <li><i class="fas fa-check-circle"></i>Include numbers and letters</li>
                                    <li><i class="fas fa-check-circle"></i>Include special characters</li>
                                </ul>
                            </div>
                            
                            <button type="submit" name="signup" class="btn btn-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                            
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger mt-3">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php echo htmlspecialchars($error); ?>
                                </div>
                            <?php endif; ?>
                        </form>
                        
                        <div class="footer-links">
                            <a href="#"><i class="fas fa-headset"></i>Need Help?</a>
                            <a href="#"><i class="fas fa-shield-alt"></i>Security Info</a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <small class="text-white">
                        <i class="fas fa-shield-alt me-2"></i>Secure Registration Process
                        <br>
                        &copy; <?php echo date('Y'); ?> Russel's Poultry Operations
                    </small>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 