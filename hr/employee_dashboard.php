<?php
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header('Location: login_employee.php');
    exit();
}

// Fetch employee details
$employee_id = $_SESSION['employee_id'];
$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();

// Fetch pending tasks count
$sql = "SELECT COUNT(*) as pending_count FROM tasks WHERE employee_id = ? AND status != 'Completed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$pending_count = $result->fetch_assoc()['pending_count'];

// Fetch average rating
$sql = "SELECT AVG(rating) as average_rating FROM performance_reviews WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$average_rating = $result->fetch_assoc()['average_rating'] ?? 0;

// Fetch upcoming schedules
$sql = "SELECT * FROM schedules WHERE employee_id = ? AND shift_start >= CURRENT_DATE ORDER BY shift_start ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$schedules = $stmt->get_result();

// Fetch tasks
$sql = "SELECT * FROM tasks WHERE employee_id = ? ORDER BY due_date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$tasks = $stmt->get_result();

// Fetch performance reviews
$sql = "SELECT * FROM performance_reviews WHERE employee_id = ? ORDER BY review_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$reviews = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard - Russel's Chicken Delights</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Enhanced color scheme */
            --primary-color: #FF6B35;     /* Warmer, more vibrant orange */
            --secondary-color: #FFB400;    /* Richer golden yellow */
            --accent-color: #FFF1D6;       /* Softer warm yellow */
            --text-dark: #2D3047;         /* Deeper, richer text color */
            --card-bg: rgba(255, 252, 247, 0.98); /* Warmer white */
            
            /* Enhanced typography system */
            --font-primary: 'Inter', system-ui, -apple-system, sans-serif;
            --font-heading: 'Plus Jakarta Sans', var(--font-primary);
            
            /* Refined font sizes using a more harmonious scale */
            --text-xs: clamp(0.75rem, 0.7rem + 0.25vw, 0.875rem);
            --text-sm: clamp(0.875rem, 0.8rem + 0.25vw, 1rem);
            --text-base: clamp(1rem, 0.9rem + 0.25vw, 1.125rem);
            --text-lg: clamp(1.125rem, 1rem + 0.25vw, 1.25rem);
            --text-xl: clamp(1.25rem, 1.1rem + 0.25vw, 1.5rem);
            --text-2xl: clamp(1.5rem, 1.3rem + 0.25vw, 1.875rem);
            --text-3xl: clamp(2rem, 1.8rem + 0.25vw, 2.5rem);
            
            /* Enhanced spacing and transitions */
            --spacing-xs: 0.5rem;
            --spacing-sm: 0.75rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            /* Updated background with chicken-themed pattern */
            background: linear-gradient(135deg, rgba(93, 64, 55, 0.95), rgba(93, 64, 55, 0.85)),
                        url('chicken-pattern.png'); /* Add a subtle chicken pattern background */
            background-size: 200px;
            background-repeat: repeat;
            font-family: var(--font-primary);
            font-size: var(--text-base);
            line-height: var(--leading-relaxed);
            letter-spacing: var(--tracking-normal);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            color: var(--text-dark);
        }

        .dashboard-card {
            border-left: 6px solid var(--primary-color);
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            padding: 30px;
            background-size: 150px;
            border-radius: 15px;
            margin-bottom: 25px;
            height: calc(100vh - 40px);
            overflow-y: scroll;
            overflow-x: hidden;
            transition: var(--transition);
        }

        .sidebar {
            background: var(--card-bg) url('feather-pattern.png') left bottom no-repeat;
            background-size: 100px;
            border-radius: 15px;
            padding: 25px;
            height: calc(100vh - 40px);
            position: sticky;
            top: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .nav-link {
            color: var(--text-dark);
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: var(--transition);
            font-weight: 500;
            border-left: 4px solid transparent;
            font-size: 0.7rem;
            letter-spacing: var(--tracking-normal);
        }

        .nav-link:hover, .nav-link.active {
            background: var(--accent-color);
            color: var(--primary-color);
            border-left: 4px solid var(--primary-color);
            transform: translateX(5px);
        }

        .nav-link i {
            margin-right: 10px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--card-bg), white);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            padding: var(--spacing-lg);
            color: var(--text-dark);
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: var(--text-2xl);
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: var(--spacing-xs);
        }

        .profile-section {
            text-align: center;
            padding: 25px 0;
            margin-bottom: 35px;
            border-bottom: 2px solid rgba(0,0,0,0.05);
            position: relative;
        }

        .profile-section::after {
            content: '🐔';
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 24px;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 5px solid var(--secondary-color);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table tbody tr {
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.03);
            border-radius: 10px;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--secondary-color);
        }

        .table th {
            border: none;
            color: var(--text-dark);
            font-weight: 600;
            padding: 1rem 1.25rem;
            font-size: var(--text-xs);
            text-transform: uppercase;
            letter-spacing: var(--tracking-wide);
        }

        .table td {
            border: none;
            padding: 1rem 1.25rem;
            vertical-align: middle;
            font-size: var(--text-sm);
            line-height: var(--leading-normal);
        }

        .logout-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            width: 100%;
            margin-top: 25px;
            font-weight: 500;
            transition: var(--transition);
            border-bottom: 4px solid #D84315;
        }

        .logout-btn:hover {
            background: #D84315;
            border-bottom: 4px solid var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.05);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .main-container {
            height: calc(100vh - 40px);
            overflow: hidden;
            padding-right: 15px;
        }

        /* Headings */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 600;
            line-height: var(--leading-tight);
            letter-spacing: var(--tracking-tight);
            color: var(--text-dark);
        }

        h2 {
            font-size: var(--text-3xl);
            margin-bottom: 1.5rem;
        }

        h4 {
            font-size: var(--text-xl);
            margin-bottom: 1.25rem;
        }

        /* Profile section */
        .profile-section h5 {
            font-size: var(--text-lg);
            margin-bottom: 0.25rem;
        }

        .profile-section small {
            font-size: var(--text-xs);
            letter-spacing: var(--tracking-wide);
            opacity: 0.8;
        }

        /* Badges */
        .badge {
            font-size: var(--text-xs);
            font-weight: 500;
            letter-spacing: var(--tracking-wide);
        }

        /* Add proper paragraph spacing */
        p {
            margin-bottom: 1rem;
            max-width: 65ch; /* Optimal line length for readability */
        }

        /* Update the stat cards spacing and alignment */
        .stat-card {
            /* ... existing properties ... */
            height: 100%;  /* Ensure equal height */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 30px 25px;  /* Increased padding */
        }

        /* Adjust main container spacing */
        .main-container {
            height: 100vh;
            padding: 20px 0;
            overflow-y: auto;
        }

        /* Update dashboard card styling */
        .dashboard-card {
            height: auto;  /* Remove fixed height */
            min-height: calc(100vh - 80px);  /* Minimum height with padding */
            margin: 0;  /* Remove margin */
            padding: 25px;  /* Consistent padding */
        }

        /* Adjust sidebar positioning */
        .sidebar {
            height: calc(100vh - 40px);
            margin-bottom: 20px;
            position: sticky;
            top: 20px;
        }

        /* Update table spacing */
        .table td, .table th {
            padding: 1rem;  /* Consistent padding */
            vertical-align: middle;
        }

        /* Add section spacing */
        .section-content {
            margin-top: 2rem;
            padding: 1rem 0;
        }

        /* Update profile section spacing */
        .profile-section {
            padding: 20px 0;
            margin-bottom: 25px;
        }

        /* Add container padding */
        .container-fluid {
            padding: 20px;
            overflow: hidden; /* Prevent container scrolling */
            height: 100vh; /* Full viewport height */
            position: fixed; /* Keep container fixed */
            width: 100%; /* Full width */
        }

        /* Update row spacing */
        .row {
            margin-bottom: 1.5rem;
        }

        /* Add responsive padding */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 10px;
                position: relative;
                height: auto;
                overflow-y: auto;
            }
            
            .dashboard-card,
            .sidebar {
                margin-bottom: 15px;
                height: auto;
            }
            
            .sidebar {
                height: auto;
                position: relative;
                top: 0;
                margin-bottom: 20px;
            }
            
            .dashboard-card {
                height: auto;
                overflow: visible;
                padding: 15px;
            }
            
            .main-container {
                height: auto;
                overflow: visible;
                padding-right: 0;
            }
            
            .stat-card {
                margin-bottom: 15px;
            }
            
            /* Adjust table for mobile */
            .table-responsive {
                border: none;
            }
            
            .table td, .table th {
                white-space: nowrap;
                min-width: 100px;
            }
            
            /* Adjust profile section */
            .profile-section {
                padding: 15px 0;
            }
            
            .profile-image {
                width: 80px;
                height: 80px;
            }
            
            /* Make nav links more touch-friendly */
            .nav-link {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            
            /* Adjust spacing for mobile */
            .row {
                margin-bottom: 1rem;
            }
            
            .section-content {
                margin-top: 1rem;
            }
        }

        /* Additional mobile optimizations */
        @media (max-width: 576px) {
            .stat-card h3 {
                font-size: var(--text-xl);
            }
            
            h4 {
                font-size: var(--text-lg);
            }
            
            /* Stack table cells on mobile */
            .table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border-radius: 10px;
                padding: 10px;
            }
            
            .table td {
                display: block;
                text-align: right;
                padding: 0.5rem;
                border: none;
            }
            
            .table td::before {
                content: attr(data-label);
                float: left;
                font-weight: bold;
            }
            
            .table thead {
                display: none;
            }
        }

        /* Add custom scrollbar styling for better visibility */
        .dashboard-card::-webkit-scrollbar {
            width: 8px;
        }

        .dashboard-card::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.05);
            border-radius: 10px;
        }

        .dashboard-card::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .main-container {
            height: 100vh;
            overflow: hidden; /* Prevent scrolling */
            padding-right: 15px;
            position: relative; /* Ensure proper stacking context */
        }

        /* Enhanced card styling */
        .dashboard-card {
            border-left: 6px solid var(--primary-color);
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        /* Enhanced stat cards */
        .stat-card {
            background: linear-gradient(135deg, var(--card-bg), white);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            padding: var(--spacing-lg);
        }

        .stat-card h3 {
            font-size: var(--text-2xl);
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: var(--spacing-xs);
        }

        /* Enhanced table styling */
        .table tbody tr {
            border-radius: 12px;
            transition: var(--transition);
        }

        .table td {
            font-size: var(--text-sm);
            color: var(--text-dark);
            padding: var(--spacing-md) var(--spacing-lg);
        }

        /* Enhanced typography for headings */
        h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* Enhanced profile section */
        .profile-section {
            background: linear-gradient(135deg, var(--accent-color), white);
            border-radius: 16px;
            padding: var(--spacing-lg);
        }

        .profile-image {
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        /* Enhanced navigation */
        .nav-link {
            font-size: var(--text-sm);
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 8px;
            transition: var(--transition);
        }

        .nav-link:hover {
            background: var(--accent-color);
            transform: translateX(var(--spacing-xs));
        }

        /* Enhanced badges */
        .badge {
            font-size: var(--text-xs);
            font-weight: 600;
            padding: 0.35em 0.8em;
            border-radius: 6px;
            letter-spacing: 0.03em;
        }

        /* Add subtle animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-content {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>
<body>
    <div class="floating-chickens">
        <img src="chicken-icon-1.png" class="floating-chicken" alt="">
        <img src="chicken-icon-2.png" class="floating-chicken" alt="">
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <div class="profile-section">
                        <img src="chicken.jpg" alt="Profile" class="profile-image">
                        <h5><?php echo htmlspecialchars($employee['name']); ?></h5>
                        <small class="text-muted">Employee ID: <?php echo htmlspecialchars($employee['id']); ?></small>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#dashboard"><i class="fas fa-home"></i>Dashboard</a>
                        <a class="nav-link" href="#tasks"><i class="fas fa-tasks"></i>Tasks</a>
                        <a class="nav-link" href="#schedule"><i class="fas fa-calendar"></i>Schedule</a>
                        <a class="nav-link" href="#performance"><i class="fas fa-chart-bar"></i>Performance</a>
                        <a class="nav-link" href="#settings"><i class="fas fa-cog"></i>Settings</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>

                        
                    </nav>
                    
                  
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 main-container">
                <div class="dashboard-card p-4">
                    <div class="welcome-section mb-4">
                        <div class="alert alert-light border-start border-4 border-warning shadow-sm d-flex align-items-center" role="alert">
                            <div class="me-3">
                                <i class="fas fa-hand-wave fs-4 text-warning"></i>
                            </div>
                            <div>
                                <h4 class="alert-heading mb-1">Welcome, <?php echo htmlspecialchars($employee['name']); ?>!</h4>
                                <p class="mb-0 text-muted">Russell's Chicken Delights is glad to have you on board.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Row -->
                    <div class="row" id="dashboard">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3><?php echo $pending_count; ?></h3>
                                <p class="mb-0">Pending Tasks</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3><?php echo number_format($average_rating, 1); ?>/5</h3>
                                <p class="mb-0">Average Rating</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3><?php echo $schedules->num_rows; ?></h3>
                                <p class="mb-0">Upcoming Shifts</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tasks Section -->
                    <div class="mt-4 section-content" id="tasks" style="display: none;">
                        <h4>My Tasks</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($task = $tasks->fetch_assoc()): ?>
                                    <tr>
                                        <td data-label="Title"><?php echo htmlspecialchars($task['title']); ?></td>
                                        <td data-label="Description"><?php echo htmlspecialchars($task['description']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $task['status'] == 'Completed' ? 'success' : 
                                                    ($task['status'] == 'In Progress' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo htmlspecialchars($task['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($task['due_date'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Schedule Section -->
                    <div class="mt-4 section-content" id="schedule" style="display: none;">
                        <h4>My Schedule</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Shift Start</th>
                                        <th>Shift End</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($schedule = $schedules->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($schedule['shift_start'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($schedule['shift_start'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($schedule['shift_end'])); ?></td>
                                        <td><?php 
                                            $start = new DateTime($schedule['shift_start']);
                                            $end = new DateTime($schedule['shift_end']);
                                            $diff = $start->diff($end);
                                            echo $diff->format('%h hrs %i mins');
                                        ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Performance Reviews Section -->
                    <div class="mt-4 section-content" id="performance" style="display: none;">
                        <h4>Performance Reviews</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Rating</th>
                                        <th>Comments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($review = $reviews->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($review['review_date'])); ?></td>
                                        <td>
                                            <div class="text-warning">
                                                <?php 
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $review['rating'] ? '★' : '☆';
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($review['comments']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Settings Section -->
                    <div class="mt-4 section-content" id="settings" style="display: none;">
                        <h4 class="mb-2 fs-5">Account Settings</h4>
                        
                        <!-- Personal Information -->
                        <div class="card mb-2" style="max-width: 1000px;">
                            <div class="card-body p-2">
                                <form id="personal-info-form" class="row g-1">
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Name</label>
                                        <input type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($employee['name']); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Email</label>
                                        <input type="email" class="form-control form-control-sm" value="<?php echo htmlspecialchars($employee['email']); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Phone</label>
                                        <input type="tel" class="form-control form-control-sm" value="<?php echo htmlspecialchars($employee['phone'] ?? ''); ?>">
                                    </div>
                                    <div class="col-12 mt-1">
                                        <button type="submit" class="btn btn-primary btn-sm py-1">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Password & Notifications -->
                        <div class="row g-2" style="max-width: 1000px;">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body p-2">
                                        <h6 class="card-title small fw-bold mb-1">Change Password</h6>
                                        <form id="password-form">
                                            <input type="password" class="form-control form-control-sm mb-1" placeholder="Current Password">
                                            <input type="password" class="form-control form-control-sm mb-1" placeholder="New Password">
                                            <input type="password" class="form-control form-control-sm mb-1" placeholder="Confirm Password">
                                            <button type="submit" class="btn btn-primary btn-sm py-1">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body p-2">
                                        <h6 class="card-title small fw-bold mb-1">Notifications</h6>
                                        <div class="form-check form-switch mb-1">
                                            <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                                            <label class="form-check-label small" for="emailNotif">Email Notifications</label>
                                        </div>
                                        <div class="form-check form-switch mb-1">
                                            <input class="form-check-input" type="checkbox" id="smsNotif">
                                            <label class="form-check-label small" for="smsNotif">SMS Notifications</label>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm py-1">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show dashboard by default
            document.getElementById('dashboard').style.display = 'block';
            
            // Add click handlers to nav links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    // Remove active class from all links
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all sections
                    document.querySelectorAll('.section-content, #dashboard').forEach(section => {
                        section.style.display = 'none';
                    });
                    
                    // Show selected section
                    const targetId = this.getAttribute('href').substring(1);
                    const targetSection = document.getElementById(targetId);
                    if (targetSection) {
                        targetSection.style.display = 'block';
                    }
                });
            });

            // Handle initial hash in URL
            const initialHash = window.location.hash || '#dashboard';
            document.querySelector(`a[href="${initialHash}"]`)?.click();
        });
    </script>
</body>
</html> 