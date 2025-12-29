<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's profile
$stmt = $conn->prepare("SELECT * FROM training_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.8rem 1rem !important;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: var(--secondary-color);
            border-radius: 4px;
        }
        
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 10px;
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-title {
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        
        .welcome-section {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .welcome-title {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .activity-item {
            border-left: 3px solid var(--accent-color);
            padding-left: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .activity-title {
            color: var(--secondary-color);
            font-weight: 600;
        }
        
        .activity-date {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>CTMS Manager Dashboard
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <?php if ($_SESSION['role'] == 'manager'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="profiles/manage.php">Manage Profiles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="messages/send.php">Send Messages</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($_SESSION['role'] == 'staff'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="students/manage.php">Manage Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="activities/manage.php">Manage Activities</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($_SESSION['role'] == 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="activities/view.php">View Activities</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">My Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="welcome-section">
            <h2 class="welcome-title">
                <i class="fas fa-user-circle me-2"></i>
                Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
            </h2>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-id-card me-2"></i>Profile Information
                        </h5>
                        <?php if ($profile): ?>
                            <div class="mt-3">
                                <p><i class="fas fa-user me-2"></i><?php echo htmlspecialchars($profile['full_name']); ?></p>
                                <p><i class="fas fa-building me-2"></i><?php echo htmlspecialchars($profile['department']); ?></p>
                                <p><i class="fas fa-briefcase me-2"></i><?php echo htmlspecialchars($profile['position']); ?></p>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mt-3">Profile not yet completed.</p>
                            <a href="profile.php" class="btn btn-primary">
                                <i class="fas fa-user-edit me-2"></i>Complete Profile
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-clock me-2"></i>Recent Activities
                        </h5>
                        <?php
                        $stmt = $conn->query("SELECT * FROM activities ORDER BY start_datetime DESC LIMIT 5");
                        $activities = $stmt->fetchAll();
                        
                        foreach ($activities as $activity): ?>
                            <div class="activity-item">
                                <h6 class="activity-title"><?php echo htmlspecialchars($activity['title']); ?></h6>
                                <p class="mb-1"><?php echo htmlspecialchars($activity['description']); ?></p>
                                <span class="activity-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo date('M d, Y H:i', strtotime($activity['start_datetime'])); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>