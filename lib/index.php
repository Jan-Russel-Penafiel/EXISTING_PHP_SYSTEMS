<?php
session_start();

// Check if user is not logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <!-- Add Bootstrap CSS and Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Base styles */
        body {
            background: #0a0a0f;
            background-image: 
                linear-gradient(45deg, rgba(0, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(-45deg, rgba(255, 0, 255, 0.05) 1px, transparent 1px);
            background-size: 100px 100px;
            min-height: 100vh;
            font-family: 'Orbitron', sans-serif;
            padding: 2rem 0;
        }

        /* Card improvements */
        .card {
            border: 1px solid rgba(0, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.1);
            background: rgba(13, 14, 20, 0.95);
            backdrop-filter: blur(20px);
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 50px rgba(0, 255, 255, 0.2);
            border-color: rgba(0, 255, 255, 0.3);
        }

        /* Navigation improvements */
        .nav-link {
            font-size: 1.1rem;
            padding: 1.4rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 8px;
            background: rgba(20, 21, 30, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.1);
            margin-bottom: 1rem;
            position: relative;
            overflow: hidden;
            color: #00ffff;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(145deg, rgba(0, 255, 255, 0.1), rgba(255, 0, 255, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .nav-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            border-color: #00ffff;
            color: #fff;
            text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
        }

        /* Title and welcome message improvements */
        .system-title {
            color: #00ffff;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 2.4rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
            }
            to {
                text-shadow: 0 0 20px rgba(0, 255, 255, 0.8),
                             0 0 30px rgba(0, 255, 255, 0.6);
            }
        }

        .welcome-text {
            color: #b4b4b4;
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            font-weight: 500;
            position: relative;
            padding-bottom: 1.5rem;
        }

        .welcome-text::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background: linear-gradient(to right, #00ffff, #ff00ff);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }

        /* Icon improvements */
        .icon-large {
            font-size: 1.8rem;
            margin-right: 18px;
            transition: transform 0.3s ease;
            color: #00ffff;
        }

        /* Logout button improvements */
        .logout-btn {
            margin-top: 3.5rem;
            border-radius: 8px;
            background: linear-gradient(145deg, #ff0055, #ff0000);
            border: 1px solid rgba(255, 0, 0, 0.3);
            color: white;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .logout-btn:hover {
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.3);
            border-color: #ff0000;
        }

        /* Add glitch effect class */
        .glitch-hover:hover {
            animation: glitch 0.3s linear infinite;
        }

        @keyframes glitch {
            0% {
                transform: translate(0);
            }
            20% {
                transform: translate(-2px, 2px);
            }
            40% {
                transform: translate(-2px, -2px);
            }
            60% {
                transform: translate(2px, 2px);
            }
            80% {
                transform: translate(2px, -2px);
            }
            100% {
                transform: translate(0);
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card-body p-5">
                        <h1 class="system-title text-center mb-4" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-book-half icon-large"></i>
                            Library Management
                        </h1>
                        <p class="text-center welcome-text" data-aos="fade-up" data-aos-delay="400">
                            Welcome, Admin! | <?php echo date('l, F j, Y'); ?>
                        </p>
                        <a class="nav-link btn d-flex align-items-center" href="admin_dashboard.php" data-aos="fade-up" data-aos-delay="850">
                                <i class="bi bi-speedometer2 icon-large"></i>
                                <span>Admin Dashboard</span>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>
                        <nav class="nav flex-column gap-3">
                            <a class="nav-link btn d-flex align-items-center" href="books.php" data-aos="fade-up" data-aos-delay="600">
                                <i class="bi bi-book icon-large"></i>
                                <span>Manage Books</span>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>
                            <a class="nav-link btn d-flex align-items-center" href="users.php" data-aos="fade-up" data-aos-delay="700">
                                <i class="bi bi-people icon-large"></i>
                                <span>Manage Users</span>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>
                            <a class="nav-link btn d-flex align-items-center" href="borrow.php" data-aos="fade-up" data-aos-delay="800">
                                <i class="bi bi-arrow-left-right icon-large"></i>
                                <span>Borrow/Return Books</span>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>
                         
                            <a class="nav-link btn btn-danger logout-btn d-flex align-items-center" href="logout.php" data-aos="fade-up" data-aos-delay="900">
                                <i class="bi bi-box-arrow-right icon-large"></i>
                                <span>Logout</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add a subtle animation library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <!-- Add Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
