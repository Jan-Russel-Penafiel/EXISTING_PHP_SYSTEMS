<?php
session_start();
include 'db.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }

    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    try {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ? AND email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $_POST['password'] === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    } catch (Exception $e) {
        $error = "An error occurred. Please try again later.";
        // Log the real error message securely
        error_log($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Administrator Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0f172a;
            --primary-hover: #1e293b;
            --secondary-color: #3b82f6;
            --accent-color: #f59e0b;
            --background-start: #f8fafc;
            --background-end: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --error-color: #ef4444;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* Admin theme specific background pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(45deg, var(--primary-color) 25%, transparent 25%),
                linear-gradient(-45deg, var(--primary-color) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, var(--primary-color) 75%),
                linear-gradient(-45deg, transparent 75%, var(--primary-color) 75%);
            background-size: 20px 20px;
            opacity: 0.02;
            z-index: -1;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.98);
            padding: 3.5rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 480px;
            position: relative;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Admin portal header */
        .admin-header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .admin-logo {
            background: var(--primary-color);
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .admin-logo i {
            color: white;
            font-size: 2rem;
        }

        h2 {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .admin-subtitle {
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label i {
            color: var(--secondary-color);
            font-size: 1rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 1.2rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            background-color: white;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--secondary-color);
            outline: none;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        button {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.15);
        }

        .error-message {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: var(--error-color);
            padding: 1rem;
            border-radius: 12px;
            margin-top: 1.2rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links {
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-color);
            display: flex;
            justify-content: space-between;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .footer-links a:hover {
            color: var(--secondary-color);
        }

        /* Security badge */
        .security-badge {
            position: absolute;
            top: -12px;
            right: -12px;
            background: var(--accent-color);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        @media (max-width: 640px) {
            .login-container {
                padding: 2rem;
                margin: 1rem;
            }

            .security-badge {
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="security-badge">
            <i class="fas fa-shield-alt"></i>
            <span>Secure Access</span>
        </div>

        <div class="admin-header">
            <div class="admin-logo">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>Administrator Portal</h2>
            <div class="admin-subtitle">Secure access to management console</div>
        </div>
        
        <form method="POST" id="loginForm">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <div class="form-group">
                <label>
                    <i class="fas fa-user-tie"></i>
                    Administrator ID
                </label>
                <input type="text" id="username" name="username" placeholder="Enter your admin ID" required>
            </div>
            
            <div class="form-group">
                <label>
                    <i class="fas fa-envelope"></i>
                    Email Address
                </label>
                <input type="text" id="email" name="email" placeholder="Enter your email address" required>
            </div>
            
            <div class="form-group">
                <label>
                    <i class="fas fa-lock"></i>
                    Password
                </label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" id="submitBtn">
                <i class="fas fa-sign-in-alt"></i>
                <span>Access Console</span>
            </button>
            
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
        </form>
        
        <div class="footer-links">
            <a href="reset_credentials.php">
                <i class="fas fa-key"></i>
                <span>Reset Credentials</span>
            </a>
            <a href="support.php">
                <i class="fas fa-headset"></i>
                <span>Technical Support</span>
            </a>
        </div>
    </div>

    <script>
        // Loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = document.getElementById('submitBtn');
            const span = button.querySelector('span');
            const icon = button.querySelector('i');
            
            span.textContent = 'Authenticating...';
            icon.className = 'fas fa-circle-notch fa-spin';
            button.style.opacity = '0.8';
        });
    </script>
</body>
</html>
