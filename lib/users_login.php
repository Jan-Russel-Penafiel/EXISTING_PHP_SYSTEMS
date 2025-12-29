<?php
session_start(); // Start session for user authentication
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Check if the email exists in the database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Store user information in the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['logged_in'] = true; // Flag for session authentication

        // Redirect to dashboard
        header("Location: user_dashboard.php");
        exit;
    } else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add custom styles -->
 

<style>
    body {
        background: linear-gradient(135deg, #0a0a2e 0%, #1a1a4a 100%);
        min-height: 100vh;
        position: relative;
        color: #e0e0ff;
    }
    
    /* Enhanced animated background */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 15% 15%, rgba(77, 124, 255, 0.15) 0%, transparent 35%),
            radial-gradient(circle at 85% 85%, rgba(0, 212, 255, 0.15) 0%, transparent 35%),
            url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M54.627 0l.83.828-1.415 1.415L51.8 0h2.827zM5.373 0l-.83.828L5.96 2.243 8.2 0H5.374zM48.97 0l3.657 3.657-1.414 1.414L46.143 0h2.828zM11.03 0L7.372 3.657 8.787 5.07 13.857 0H11.03zm32.284 0L49.8 6.485 48.384 7.9l-7.9-7.9h2.83zM16.686 0L10.2 6.485 11.616 7.9l7.9-7.9h-2.83zM22.344 0L13.858 8.485 15.272 9.9l7.9-7.9h-.828zm5.656 0L17.515 10.485l1.414 1.414L30 0h-2zm5.657 0l-9.9 9.9 1.415 1.414L35.657 0h-2zm5.657 0l-9.9 9.9 1.415 1.414L41.314 0h-2zm5.657 0l-9.9 9.9 1.415 1.414L46.97 0h-2zM32 0l-9.9 9.9 1.415 1.414L33.414 0H32zm-5.657 0L16.443 9.9l1.415 1.414L27.757 0h-2zM32 0l-9.9 9.9 1.415 1.414L33.414 0H32z' fill='rgba(77, 124, 255, 0.05)' fill-rule='evenodd'/%3E%3C/svg%3E");
        animation: backgroundPulse 15s infinite alternate;
    }

    @keyframes backgroundPulse {
        0% { opacity: 0.5; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.1); }
    }

    .login-logo {
        width: 150px;
        height: 150px;
        margin: 0 auto 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #4d7cff 0%, #00d4ff 100%);
        border-radius: 50%;
        border: 3px solid rgba(255, 255, 255, 0.1);
        box-shadow: 
            0 0 30px rgba(77, 124, 255, 0.5),
            inset 0 0 20px rgba(255, 255, 255, 0.2);
        position: relative;
    }

    .login-logo i {
        font-size: 4rem;
        color: white;
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
    }

    .login-logo::after {
        content: '';
        position: absolute;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        border: 2px solid rgba(77, 124, 255, 0.3);
        animation: logoRing 2s infinite;
    }

    @keyframes logoRing {
        0% { transform: scale(1); opacity: 1; }
        100% { transform: scale(1.4); opacity: 0; }
    }

    .card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 
            0 15px 35px rgba(0, 0, 0, 0.3),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        backdrop-filter: blur(15px);
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.07);
        border-color: #4d7cff;
        box-shadow: 
            0 0 20px rgba(77, 124, 255, 0.3),
            inset 0 0 10px rgba(77, 124, 255, 0.1);
        color: #fff;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4d7cff 0%, #00d4ff 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(77, 124, 255, 0.4);
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 600;
        padding: 12px;
        border-radius: 10px;
        position: relative;
        overflow: hidden;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        animation: buttonShine 3s infinite;
    }

    @keyframes buttonShine {
        0% { transform: translateX(-100%) rotate(45deg); }
        100% { transform: translateX(100%) rotate(45deg); }
    }

    .input-group-text {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-right: none;
        color: #4d7cff;
    }

    .input-group-text i {
        filter: drop-shadow(0 0 5px rgba(77, 124, 255, 0.5));
    }

    /* Glowing text effects */
    .card-title {
        color: #fff;
        text-shadow: 0 0 10px rgba(77, 124, 255, 0.5);
        letter-spacing: 2px;
    }

    .form-label {
        color: #a0a0ff;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
    }
</style>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <div class="login-logo">
                            <i class="fas fa-user-astronaut"></i>
                        </div>
                        <h1 class="card-title text-center h3 mb-4 fw-bold">USER LOGIN</h1>
                        <form method="POST">
                            <div class="mb-1">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control" 
                                           name="email" 
                                           placeholder="Enter your email"
                                           required>
                                </div>
                            </div>
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                </button>
                            </div>
                            <div class="text-center">
                                <a href="forgot_email.php" class="text-decoration-none text-primary">Forgot your email?</a>
                                <hr class="my-4">
                            </div>
                        </form>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger mt-3 text-center">
                                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
