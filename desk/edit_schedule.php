<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: manage_schedules.php');
    exit();
}

// Fetch schedule details
$stmt = $conn->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
$stmt->execute([$_GET['id']]);
$schedule = $stmt->fetch();

if (!$schedule) {
    header('Location: manage_schedules.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $conn->prepare("UPDATE schedules SET 
                              flight_number = ?,
                              location_from = ?,
                              location_to = ?,
                              departure_date = ?,
                              departure_time = ?,
                              available_seats = ?,
                              price = ?
                              WHERE schedule_id = ?");
        
        $stmt->execute([
            $_POST['flight_number'],
            $_POST['location_from'],
            $_POST['location_to'],
            $_POST['departure_date'],
            $_POST['departure_time'],
            $_POST['available_seats'],
            $_POST['price'],
            $_GET['id']
        ]);
        
        $success = "Schedule updated successfully!";
        
        // Refresh schedule data
        $stmt = $conn->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
        $stmt->execute([$_GET['id']]);
        $schedule = $stmt->fetch();
    } catch(PDOException $e) {
        $error = "Error updating schedule: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Schedule - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand">Edit Schedule</a>
            <div class="navbar-nav ms-auto">
                <a href="manage_schedules.php" class="nav-link">Back to Schedules</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Edit Flight Schedule</h4>
            </div>
            <div class="card-body">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Flight Number</label>
                            <input type="text" name="flight_number" class="form-control" 
                                   value="<?php echo htmlspecialchars($schedule['flight_number']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label>From</label>
                            <select name="location_from" class="form-control" required>
                                <option value="">Select Origin</option>
                                <?php
                                $locations = ['Manila', 'Cebu', 'Davao', 'Iloilo', 'Bacolod', 'Tacloban'];
                                foreach ($locations as $location) {
                                    $selected = ($location == $schedule['location_from']) ? 'selected' : '';
                                    echo "<option value=\"$location\" $selected>$location</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>To</label>
                            <select name="location_to" class="form-control" required>
                                <option value="">Select Destination</option>
                                <?php
                                foreach ($locations as $location) {
                                    $selected = ($location == $schedule['location_to']) ? 'selected' : '';
                                    echo "<option value=\"$location\" $selected>$location</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Available Seats</label>
                            <input type="number" name="available_seats" class="form-control" 
                                   value="<?php echo $schedule['available_seats']; ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Departure Date</label>
                            <input type="date" name="departure_date" class="form-control" 
                                   value="<?php echo $schedule['departure_date']; ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Departure Time</label>
                            <input type="time" name="departure_time" class="form-control" 
                                   value="<?php echo $schedule['departure_time']; ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Price</label>
                            <input type="number" name="price" step="0.01" class="form-control" 
                                   value="<?php echo $schedule['price']; ?>" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update Schedule</button>
                        <a href="manage_schedules.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 