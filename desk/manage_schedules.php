<?php
session_start();
require_once 'config.php';

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle schedule deletion
if (isset($_GET['delete'])) {
    try {
        // First check if there are any bookings for this schedule
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE schedule_id = ?");
        $checkStmt->execute([$_GET['delete']]);
        $bookingCount = $checkStmt->fetchColumn();

        if ($bookingCount > 0) {
            $_SESSION['error'] = "Cannot delete this schedule because it has existing bookings.";
            header('Location: manage_schedules.php');
            exit();
        }

        // If no bookings exist, proceed with deletion
        $stmt = $conn->prepare("DELETE FROM schedules WHERE schedule_id = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['success'] = "Schedule deleted successfully!";
        header('Location: manage_schedules.php');
        exit();
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error deleting schedule: " . $e->getMessage();
        header('Location: manage_schedules.php');
        exit();
    }
}

// Fetch all schedules
try {
    $stmt = $conn->query("SELECT * FROM schedules ORDER BY departure_date, departure_time");
    $schedules = $stmt->fetchAll();
} catch(PDOException $e) {
    $_SESSION['error'] = "Error fetching schedules: " . $e->getMessage();
    $schedules = [];
}

// Get statistics
$stats = [
    'total_flights' => $conn->query("SELECT COUNT(*) FROM schedules")->fetchColumn(),
    'today_flights' => $conn->query("SELECT COUNT(*) FROM schedules WHERE DATE(departure_date) = CURRENT_DATE")->fetchColumn(),
    'fully_booked' => $conn->query("SELECT COUNT(*) FROM schedules WHERE available_seats = 0")->fetchColumn(),
    'total_revenue' => $conn->query("SELECT COALESCE(SUM(amount), 0) FROM payments")->fetchColumn()
];

// Add this after the deletion handling code
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Invalid form submission.";
        header('Location: manage_schedules.php');
        exit();
    }

    try {
        // Validate inputs
        if ($_POST['location_from'] == $_POST['location_to']) {
            throw new Exception("Origin and destination cannot be the same.");
        }

        if (strtotime($_POST['departure_date']) < strtotime('today')) {
            throw new Exception("Departure date cannot be in the past.");
        }

        if ($_POST['available_seats'] <= 0) {
            throw new Exception("Available seats must be greater than 0.");
        }

        if ($_POST['price'] <= 0) {
            throw new Exception("Price must be greater than 0.");
        }

        $stmt = $conn->prepare("INSERT INTO schedules (flight_number, location_from, location_to, 
                              departure_date, departure_time, available_seats, price) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['flight_number'],
            $_POST['location_from'],
            $_POST['location_to'],
            $_POST['departure_date'],
            $_POST['departure_time'],
            $_POST['available_seats'],
            $_POST['price']
        ]);

        $_SESSION['success'] = "New schedule added successfully!";
        header('Location: manage_schedules.php');
        exit();
    } catch(Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        header('Location: manage_schedules.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Schedules - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand">Schedule Management</a>
            <div class="navbar-nav ms-auto">
                <a href="admin_dashboard.php" class="nav-link">Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Flights</h5>
                        <h3><?php echo $stats['total_flights']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Today's Flights</h5>
                        <h3><?php echo $stats['today_flights']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5>Fully Booked</h5>
                        <h3><?php echo $stats['fully_booked']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>Total Revenue</h5>
                        <h3>₱<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Schedule Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>Add New Flight Schedule</h4>
            </div>
            <div class="card-body">
                <form method="POST" class="row">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="col-md-3 mb-3">
                        <label>Flight Number</label>
                        <input type="text" name="flight_number" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>From</label>
                        <select name="location_from" class="form-control" required>
                            <option value="">Select Origin</option>
                            <option value="Manila">Manila</option>
                            <option value="Cebu">Cebu</option>
                            <option value="Davao">Davao</option>
                            <option value="Iloilo">Iloilo</option>
                            <option value="Bacolod">Bacolod</option>
                            <option value="Tacloban">Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>To</label>
                        <select name="location_to" class="form-control" required>
                            <option value="">Select Destination</option>
                            <option value="Manila">Manila</option>
                            <option value="Cebu">Cebu</option>
                            <option value="Davao">Davao</option>
                            <option value="Iloilo">Iloilo</option>
                            <option value="Bacolod">Bacolod</option>
                            <option value="Tacloban">Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Available Seats</label>
                        <input type="number" name="available_seats" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Departure Date</label>
                        <input type="date" name="departure_date" class="form-control" 
                               min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Departure Time</label>
                        <input type="time" name="departure_time" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Price</label>
                        <input type="number" name="price" step="0.01" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Add Schedule</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Schedules Table -->
        <div class="card">
            <div class="card-header">
                <h4>Flight Schedules</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Flight</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Departure</th>
                                <th>Available Seats</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schedules as $schedule): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($schedule['flight_number']); ?></td>
                                <td><?php echo htmlspecialchars($schedule['location_from']); ?></td>
                                <td><?php echo htmlspecialchars($schedule['location_to']); ?></td>
                                <td><?php echo $schedule['departure_date'] . ' ' . $schedule['departure_time']; ?></td>
                                <td><?php echo $schedule['available_seats']; ?></td>
                                <td>₱<?php echo number_format($schedule['price'], 2); ?></td>
                                <td>
                                    <a href="edit_schedule.php?id=<?php echo $schedule['schedule_id']; ?>" 
                                       class="btn btn-warning btn-sm">Edit</a>
                                    <a href="?delete=<?php echo $schedule['schedule_id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this schedule?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const from = document.querySelector('[name="location_from"]').value;
        const to = document.querySelector('[name="location_to"]').value;
        
        if (from === to) {
            e.preventDefault();
            alert('Origin and destination cannot be the same!');
        }
    });
    </script>
</body>
</html> 