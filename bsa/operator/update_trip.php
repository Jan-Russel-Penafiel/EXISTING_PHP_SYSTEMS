<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'operator') {
    header('Location: ../login.php');
    exit();
}

$success = $error = '';

// Get operator's bus information
try {
    $stmt = $conn->prepare("SELECT bus_id FROM buses WHERE operator_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $bus = $stmt->fetch();
    
    if (!$bus) {
        $error = "No bus assigned to this operator";
        header("Location: dashboard.php?error=" . urlencode($error));
        exit();
    }
} catch(PDOException $e) {
    $error = "Error fetching bus information: " . $e->getMessage();
    header("Location: dashboard.php?error=" . urlencode($error));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $passenger_count = $_POST['passenger_count'];
        $departure_time = $_POST['departure_time'];
        $arrival_time = $_POST['arrival_time'];
        
        // Input validation
        if (empty($passenger_count) || empty($departure_time) || empty($arrival_time)) {
            throw new Exception("All fields are required");
        }

        if ($arrival_time <= $departure_time) {
            throw new Exception("Arrival time must be after departure time");
        }

        // Begin transaction
        $conn->beginTransaction();

        // Check if trip exists for today
        $stmt = $conn->prepare("SELECT trip_id FROM trips 
            WHERE bus_id = ? AND DATE(departure_time) = CURDATE()");
        $stmt->execute([$bus['bus_id']]);
        $existing_trip = $stmt->fetch();

        if ($existing_trip) {
            // Update existing trip
            $stmt = $conn->prepare("UPDATE trips SET 
                total_passengers = ?,
                departure_time = ?,
                arrival_time = ?,
                updated_at = NOW()
                WHERE trip_id = ?");
            $stmt->execute([
                $passenger_count,
                $departure_time,
                $arrival_time,
                $existing_trip['trip_id']
            ]);
        } else {
            // Create new trip
            $stmt = $conn->prepare("INSERT INTO trips 
                (bus_id, total_passengers, departure_time, arrival_time) 
                VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $bus['bus_id'],
                $passenger_count,
                $departure_time,
                $arrival_time
            ]);
        }

        // Update bus status
        $stmt = $conn->prepare("UPDATE buses SET 
            status = 'active',
            updated_at = NOW()
            WHERE bus_id = ?");
        $stmt->execute([$bus['bus_id']]);

        // Commit transaction
        $conn->commit();
        
        $success = "Trip details updated successfully";
        header("Location: dashboard.php?success=" . urlencode($success));
        exit();

    } catch(Exception $e) {
        // Rollback transaction on error
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $error = "Error updating trip: " . $e->getMessage();
        header("Location: dashboard.php?error=" . urlencode($error));
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Trip - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'operator_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Update Trip Details</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="trip-form-container">
                <form method="POST" class="trip-form">
                    <div class="form-group">
                        <label for="passenger_count">Total Passengers</label>
                        <input type="number" id="passenger_count" name="passenger_count" 
                            min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="departure_time">Departure Time</label>
                        <input type="datetime-local" id="departure_time" name="departure_time" 
                            required>
                    </div>

                    <div class="form-group">
                        <label for="arrival_time">Arrival Time</label>
                        <input type="datetime-local" id="arrival_time" name="arrival_time" 
                            required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Update Trip</button>
                        <button type="button" class="btn-secondary" 
                            onclick="window.location.href='dashboard.php'">Cancel</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <style>
    .trip-form-container {
        background: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin: 20px;
    }

    .trip-form {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-primary {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
    }

    .alert {
        padding: 15px;
        margin: 20px;
        border-radius: 4px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    </style>

    <script>
    // Set minimum datetime for inputs to current time
    const now = new Date();
    const nowString = now.toISOString().slice(0, 16);
    
    document.getElementById('departure_time').min = nowString;
    document.getElementById('arrival_time').min = nowString;

    // Validate arrival time is after departure time
    document.querySelector('form').addEventListener('submit', function(e) {
        const departure = new Date(document.getElementById('departure_time').value);
        const arrival = new Date(document.getElementById('arrival_time').value);
        
        if (arrival <= departure) {
            e.preventDefault();
            alert('Arrival time must be after departure time');
        }
    });
    </script>
</body>
</html> 