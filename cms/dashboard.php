<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch some basic statistics
$stmt = $conn->query("SELECT COUNT(*) as member_count FROM members");
$member_count = $stmt->fetch()['member_count'];

$stmt = $conn->query("SELECT COUNT(*) as event_count FROM events WHERE event_date >= CURDATE()");
$upcoming_events = $stmt->fetch()['event_count'];

$stmt = $conn->query("SELECT COUNT(*) as cert_count FROM certificates");
$certificate_count = $stmt->fetch()['cert_count'];

// Fetch recent activities (last 3)
$stmt = $conn->query("SELECT 
    activity_type,
    description,
    created_at 
    FROM activities 
    ORDER BY created_at DESC 
    LIMIT 3");
$recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #722F37;    /* Deep burgundy */
            --secondary-color: #B8860B;  /* Dark goldenrod */
            --accent-color: #D4AF37;     /* Metallic gold */
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('assets/images/church-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Lato', sans-serif;
        }

        h2, h3, h4{
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
        }
         h5 {
            font-family: 'Cinzel', serif;
            color: white;
        }


        .navbar {
            background: var(--primary-color) !important;
            border-bottom: 3px solid var(--accent-color);
        }

        .card {
            background-color: rgba(255, 255, 255, 0.97);
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            font-family: 'Cinzel', serif;
        }

        .bg-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000) !important;
        }

        .bg-success {
            background: linear-gradient(45deg, #28a745, #1e7e34) !important;
        }

        .bg-info {
            background: linear-gradient(45deg, var(--secondary-color), var(--accent-color)) !important;
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border-left: 5px solid var(--accent-color);
        }

        .scripture-quote {
            font-style: italic;
            text-align: center;
            color: #666;
            margin: 1rem 0;
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            background: rgba(216, 175, 55, 0.1);
        }

        /* Decorative Cross Element */
        .cross-decoration {
            position: relative;
            padding-top: 2rem;
        }

        .cross-decoration::before {
            content: '✟';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2rem;
            color: var(--accent-color);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        /* Stained Glass Effect */
        .stained-glass {
            position: relative;
            overflow: hidden;
        }

        .stained-glass::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, 
                var(--primary-color),
                var(--secondary-color),
                var(--accent-color),
                var(--secondary-color),
                var(--primary-color)
            );
        }

        /* Activity Feed Styling */
        .activity-item {
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            margin-bottom: 1rem;
            background: rgba(216, 175, 55, 0.05);
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(216, 175, 55, 0.1);
            transform: translateX(5px);
        }

        .activity-time {
            font-size: 0.8rem;
            color: #666;
        }

        /* Quick Stats */
        .quick-stat {
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--accent-color);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        /* Prayer Request Section */
        .prayer-request {
            background: linear-gradient(135deg, rgba(114, 47, 55, 0.05), rgba(216, 175, 55, 0.05));
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 2rem;
        }

        .prayer-count {
            font-size: 0.9rem;
            color: var(--primary-color);
            text-align: right;
            font-style: italic;
        }

        /* Calendar Events */
        .upcoming-event {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .event-date {
            background: var(--primary-color);
            color: white;
            padding: 0.5rem;
            border-radius: 8px;
            margin-right: 1rem;
            text-align: center;
            min-width: 60px;
        }

        .event-day {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .event-month {
            font-size: 0.8rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Church Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="members.php">Members</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attendance.php">Attendance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="certificates.php">Certificates</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="welcome-section">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <div class="scripture-quote">
                "This is the day that the Lord has made; let us rejoice and be glad in it." - Psalm 118:24
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Members</h5>
                        <p class="card-text display-4"><?php echo $member_count; ?></p>
                        <a href="members.php" class="btn btn-light">Manage Members</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Upcoming Events</h5>
                        <p class="card-text display-4"><?php echo $upcoming_events; ?></p>
                        <a href="events.php" class="btn btn-light">View Events</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Certificates</h5>
                        <p class="card-text display-4"><?php echo $certificate_count; ?></p>
                        <a href="certificates.php" class="btn btn-light">Manage Certificates</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Quick Actions
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="add_member.php" class="btn btn-outline-primary">Add New Member</a>
                            <a href="create_event.php" class="btn btn-outline-success">Create New Event</a>
                            <a href="issue_certificate.php" class="btn btn-outline-info">Issue Certificate</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card stained-glass">
                    <div class="card-header cross-decoration">
                        Recent Activities
                    </div>
                    <div class="card-body">
                        <div class="activity-item">
                            <div class="activity-time">Today, 9:30 AM</div>
                            <strong>Morning Prayer Service</strong>
                            <p class="mb-0">25 members attended</p>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">Yesterday, 6:00 PM</div>
                            <strong>Youth Group Meeting</strong>
                            <p class="mb-0">15 young members gathered</p>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">2 days ago</div>
                            <strong>New Member Registration</strong>
                            <p class="mb-0">Welcome to the Smith family!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      
                    <p class="prayer-count mt-3">Join us in prayer</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 