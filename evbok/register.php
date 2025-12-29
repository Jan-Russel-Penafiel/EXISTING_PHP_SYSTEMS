<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate input
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="alert alert-danger text-center">Invalid email format.</div>';
    } elseif (strlen($password) < 8) {
        echo '<div class="alert alert-danger text-center">Password must be at least 8 characters long.</div>';
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo '<div class="alert alert-danger text-center">Username already taken.</div>';
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);

            if ($stmt->execute()) {
                echo '<div class="alert alert-success text-center">Registration successful!</div>';
            } else {
                echo '<div class="alert alert-danger text-center">Error: ' . $stmt->error . '</div>';
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-custom {
            background: linear-gradient(135deg, #4E54FF 0%, #3F00FF 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.98);
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        .input-group {
            position: relative;
        }
        .input-group .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8e92a4;
            z-index: 10;
        }
        .form-control {
            border-radius: 16px;
            padding: 16px 45px 16px 16px;
            margin-bottom: 8px;
            border: 2px solid #eef0f7;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(107, 115, 255, 0.15);
            border-color: #6B73FF;
        }
        .password-strength {
            height: 4px;
            background: #eef0f7;
            margin-top: 8px;
            border-radius: 2px;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            width: 0;
            background: #6B73FF;
            transition: width 0.3s ease, background 0.3s ease;
        }
        .password-strength-bar.weak { width: 33%; background: #ff4646; }
        .password-strength-bar.medium { width: 66%; background: #ffd32d; }
        .password-strength-bar.strong { width: 100%; background: #2ecc71; }
        .password-feedback {
            font-size: 0.875rem;
            color: #8e92a4;
            margin-top: 5px;
        }
        .password-feedback.weak { color: #ff4646; }
        .password-feedback.medium { color: #ffd32d; }
        .password-feedback.strong { color: #2ecc71; }
        .btn-custom {
            background: linear-gradient(135deg, #4E54FF 0%, #3F00FF 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(78, 84, 255, 0.35);
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(78, 84, 255, 0.45);
            background: linear-gradient(135deg, #3F00FF 0%, #4E54FF 100%);
        }
        .card-title {
            background: linear-gradient(135deg, #4E54FF 0%, #3F00FF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }
        .form-label {
            color: #4a4f6c;
            margin-bottom: 0.5rem;
        }
        .form-text {
            color: #8e92a4;
        }
        .card-footer {
            background: #f8f9ff !important;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        .card-footer a {
            color: #4E54FF;
            transition: color 0.3s ease;
        }
        .card-footer a:hover {
            color: #3F00FF;
        }
        @media (max-width: 480px) {
            .card {
                width: 100% !important;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
<div class="bg-custom d-flex justify-content-center align-items-center">
    <div class="card shadow-lg" style="width: 480px;">
        <div class="card-body p-5">
            <h2 class="card-title text-center">Create Account</h2>
            <form method="POST">
                <div class="mb-4">
                    <label for="username" class="form-label">Email address</label>
                    <div class="input-group">
                        <input type="email" name="username" class="form-control" id="username" 
                               placeholder="name@example.com" required>
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383-4.708 2.825L15 11.105V5.383zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741zM1 11.105l4.708-2.897L1 5.383v5.722z"/>
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" id="password" 
                               placeholder="••••••••" required>
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar"></div>
                    </div>
                    <div class="password-feedback"></div>
                    <div class="form-text mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle me-1" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                            <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                        </svg>
                        Password must be at least 8 characters long
                    </div>
                </div>
                <button type="submit" class="btn btn-custom text-white w-100 mb-3">
                    Create Account
                </button>
            </form>
        </div>
        <div class="card-footer text-center p-4">
            <small>Already have an account? <a href="login.php" class="text-decoration-none fw-semibold">Sign in</a></small>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('password').addEventListener('input', function(e) {
    const password = e.target.value;
    const strengthBar = document.querySelector('.password-strength-bar');
    const feedback = document.querySelector('.password-feedback');
    
    // Remove all classes
    strengthBar.classList.remove('weak', 'medium', 'strong');
    feedback.classList.remove('weak', 'medium', 'strong');
    
    if (password.length >= 8) {
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /\d/.test(password);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);
        
        const strength = [hasUpperCase, hasLowerCase, hasNumbers, hasSpecialChar]
            .filter(Boolean).length;
        
        if (strength <= 2) {
            strengthBar.classList.add('weak');
            feedback.classList.add('weak');
            feedback.textContent = 'Weak: Try adding numbers, uppercase letters, or special characters.';
        } else if (strength === 3) {
            strengthBar.classList.add('medium');
            feedback.classList.add('medium');
            feedback.textContent = 'Medium: Consider adding more variety to your password.';
        } else {
            strengthBar.classList.add('strong');
            feedback.classList.add('strong');
            feedback.textContent = 'Strong: Your password is secure.';
        }
    } else {
        feedback.textContent = '';
    }
});
</script>
</body>
</html>
