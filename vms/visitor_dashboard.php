<?php
require_once 'config/db_connect.php';

session_start();
if (!isset($_SESSION['visitor_id'])) {
    header("Location: index.php");
    exit();
}

$visitor_id = $_SESSION['visitor_id'];
$sql = "SELECT * FROM visitors WHERE id = '$visitor_id'";
$result = mysqli_query($conn, $sql);
$visitor = mysqli_fetch_assoc($result);

// Get the last known location
$location_sql = "SELECT * FROM visitor_locations 
                 WHERE visitor_id = '$visitor_id' 
                 ORDER BY timestamp DESC LIMIT 1";
$location_result = mysqli_query($conn, $location_sql);
$last_location = mysqli_fetch_assoc($location_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Dashboard - VMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #3b82f6;
            --danger-color: #dc2626;
            --success-color: #16a34a;
            --background-color: #f8fafc;
            --card-background: #ffffff;
            --text-primary: #1f2937;
            --text-secondary: #64748b;
            --border-color: #e5e7eb;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .top-nav {
            background: var(--card-background);
            padding: 1rem 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .visitor-dashboard {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-card {
            background: var(--card-background);
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-header h3 {
            margin: 0;
            color: var(--text-primary);
            font-size: 1.25rem;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            gap: 0.5rem;
        }

        .status-active {
            background-color: #ecfdf5;
            color: var(--success-color);
            border: 1px solid #a7f3d0;
        }

        .status-inactive {
            background-color: #fef2f2;
            color: var(--danger-color);
            border: 1px solid #fecaca;
        }

        .visit-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
        }

        .visit-stat {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .visit-stat:hover {
            background: #f1f5f9;
        }

        .visit-stat h4 {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.75rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .visit-stat i {
            color: var(--primary-color);
        }

        .visit-stat p {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .qr-container {
            background: linear-gradient(145deg, #f8fafc, #f1f5f9);
            border-radius: 16px;
            padding: 2rem;
            margin: 1.5rem 0;
            text-align: center;
        }

        .qr-code {
            max-width: 200px;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin: 0 auto;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .action-button {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
        }

        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .action-button.primary {
            background-color: var(--primary-color);
        }

        .action-button.primary:hover {
            background-color: var(--primary-dark);
        }

        .action-button.secondary {
            background-color: var(--secondary-color);
        }

        .action-button.danger {
            background-color: var(--danger-color);
        }

        .location-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border-radius: 16px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .location-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .location-item {
            padding: 1rem;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        @media (max-width: 768px) {
            .visitor-dashboard {
                padding: 0 1rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <h2>Visitor Management System</h2>
    </nav>

    <div class="visitor-dashboard">
        <div class="dashboard-grid">
            <div class="info-card">
                <div class="card-header">
                    <h3>Welcome, <?php echo htmlspecialchars($visitor['name']); ?></h3>
                    <span class="status-badge <?php echo $visitor['status'] ? 'status-active' : 'status-inactive'; ?>">
                        <i class="fas <?php echo $visitor['status'] ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <?php echo $visitor['status'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($visitor['email']); ?></p>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>Visit Information</h3>
                </div>
                <div class="visit-info">
                    <div class="visit-stat">
                        <h4><i class="fas fa-clock"></i> Check-in Time</h4>
                        <p><?php echo date('H:i', strtotime($visitor['visit_date'])); ?></p>
                    </div>
                    <div class="visit-stat">
                        <h4><i class="fas fa-calendar"></i> Visit Date</h4>
                        <p><?php echo date('d M Y', strtotime($visitor['visit_date'])); ?></p>
                    </div>
                    <div class="visit-stat">
                        <h4><i class="fas fa-tasks"></i> Purpose</h4>
                        <p><?php echo htmlspecialchars($visitor['purpose']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="card-header">
                <h3><i class="fas fa-qrcode"></i> Your QR Code</h3>
            </div>
            <div class="qr-container">
                <img src="<?php echo $visitor['qr_code']; ?>" alt="QR Code" class="qr-code">
                <p>Show this QR code at security checkpoints</p>
            </div>
        </div>

        <?php if ($last_location): ?>
        <div class="info-card">
            <div class="card-header">
                <h3><i class="fas fa-map-marker-alt"></i> Location Tracking</h3>
            </div>
            <div class="location-details">
                <div class="location-item">
                    <h4><i class="fas fa-clock"></i> Last Updated</h4>
                    <p><?php echo date('Y-m-d H:i:s', strtotime($last_location['timestamp'])); ?></p>
                </div>
                <div class="location-item">
                    <h4><i class="fas fa-map-pin"></i> Coordinates</h4>
                    <p><?php echo $last_location['latitude']; ?>, <?php echo $last_location['longitude']; ?></p>
                </div>
                <div class="location-item">
                    <h4><i class="fas fa-building"></i> Location</h4>
                    <p><?php echo htmlspecialchars($last_location['location_name']); ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="action-buttons">
            <a href="visitor_location.php" class="action-button primary">
                <i class="fas fa-location-arrow"></i>
                <?php echo $last_location ? 'Update Location' : 'Start Location Sharing'; ?>
            </a>
            <a href="#" class="action-button secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print QR Code
            </a>
            <a href="logout.php" class="action-button danger">
                <i class="fas fa-sign-out-alt"></i> Sign Out
            </a>
        </div>
    </div>

    <script>
        // Check if location sharing is active
        function checkLocationStatus() {
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        // Location available
                    },
                    function(error) {
                        if (error.code === error.PERMISSION_DENIED) {
                            alert('Please enable location services to use all features.');
                        }
                    }
                );
            }
        }

        // Run on page load
        document.addEventListener('DOMContentLoaded', checkLocationStatus);
    </script>
</body>
</html> 