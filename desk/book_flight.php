<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login_client.php');
    exit();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['csrf_token']) || !isset($_POST['csrf_token']) || 
        $_SESSION['csrf_token'] !== $_POST['csrf_token']) {
        die('CSRF token validation failed');
    }
}

// Add search form

// Modify the schedule query based on search
$where_conditions = ["departure_date >= CURDATE()", "available_seats > 0"];
if (isset($_GET['from']) && !empty($_GET['from'])) {
    $where_conditions[] = "location_from = :from";
    $params[':from'] = $_GET['from'];
}
if (isset($_GET['to']) && !empty($_GET['to'])) {
    $where_conditions[] = "location_to = :to";
    $params[':to'] = $_GET['to'];
}
if (isset($_GET['date']) && !empty($_GET['date'])) {
    $where_conditions[] = "departure_date = '" . $_GET['date'] . "'";
}
$where_clause = implode(" AND ", $where_conditions);
$stmt = $conn->query("SELECT * FROM schedules WHERE $where_clause ORDER BY departure_date, departure_time");
$schedules = $stmt->fetchAll();

// Process booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_flight'])) {
    $schedule_id = filter_input(INPUT_POST, 'schedule_id', FILTER_VALIDATE_INT);
    if ($schedule_id === false || $schedule_id === null) {
        $error = "Invalid schedule ID";
    } else {
        $user_id = $_SESSION['user_id'];

        try {
            $conn->beginTransaction();

            // Check if seats are still available
            $stmt = $conn->prepare("SELECT available_seats FROM schedules WHERE schedule_id = ?");
            $stmt->execute([$schedule_id]);
            $schedule = $stmt->fetch();

            if ($schedule['available_seats'] > 0) {
                // Create booking
                $stmt = $conn->prepare("INSERT INTO bookings (user_id, schedule_id, status, payment_status) 
                                       VALUES (?, ?, 'pending', 'pending')");
                $stmt->execute([$user_id, $schedule_id]);
                $booking_id = $conn->lastInsertId();

                // Update available seats
                $stmt = $conn->prepare("UPDATE schedules SET available_seats = available_seats - 1 
                                       WHERE schedule_id = ?");
                $stmt->execute([$schedule_id]);

                $conn->commit();
                $success = "Flight booked successfully! Please proceed to payment.";
                
                // Redirect to payment page
                header("Location: process_payment.php?booking_id=" . $booking_id);
                exit();
            } else {
                $error = "Sorry, this flight is fully booked.";
            }
        } catch(PDOException $e) {
            $conn->rollBack();
            $error = "Error booking flight: " . $e->getMessage();
        }

        // Inside the booking process in book_flight.php
    // Update the description format to be more detailed and organized

    $description = "Flight Booking Details:\n\n" .
    "Flight Information:\n" .
    "- Flight Number: " . $schedule['flight_number'] . "\n" .
    "- Departure: " . date('F j, Y', strtotime($schedule['departure_date'])) . 
    " at " . date('h:i A', strtotime($schedule['departure_time'])) . "\n" .
    "- Arrival: " . date('F j, Y', strtotime($schedule['arrival_date'])) . 
    " at " . date('h:i A', strtotime($schedule['arrival_time'])) . "\n\n" .
    "Booking Information:\n" .
    "- Booking ID: " . $booking_id . "\n" .
    "- Booking Status: Pending Payment\n" .
    "- Amount Due: ₱" . number_format($schedule['price'], 2) . "\n\n" .
    "Payment Instructions:\n" .
    "1. Please complete your payment within 24 hours\n" .
    "2. Visit the payment page to process your payment\n" .
    "3. Your booking will be confirmed once payment is received";

    // Create corresponding ticket with the updated description
    $subject = "Flight Booking: " . $schedule['flight_number'];
    $description = "Booking Details:\n\n" .
                   "Booking ID: " . $booking_id . "\n" .
                   "Flight Number: " . $schedule['flight_number'] . "\n" .
                   "Departure: " . $schedule['departure_date'] . " " . $schedule['departure_time'] . "\n" .
                   "Arrival: " . $schedule['arrival_date'] . " " . $schedule['arrival_time'] . "\n" .
                   "Price: ₱" . number_format($schedule['price'], 2) . "\n\n" .
                   "Payment Status: Pending\n" .
                   "Booking Status: Pending confirmation";

    $stmt = $conn->prepare("INSERT INTO tickets (user_id, subject, description, status, priority, 
                                               schedule_id, booking_id) 
                           VALUES (?, ?, ?, 'open', 'medium', ?, ?)");
    $stmt->execute([$user_id, $subject, $description, $schedule_id, $booking_id]);
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="client_dashboard.php">Client Dashboard</a>
        <div class="navbar-nav ms-auto">
            <a href="book_flight.php" class="nav-link">Book Flight</a>
            <a href="my_bookings.php" class="nav-link">My Bookings</a>
            <a href="profile1.php" class="nav-link">Profile</a>
            <a href="logout_client.php" class="nav-link">Logout</a>
        </div>
    </div>
</nav>
    <div class="container mt-4">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h4>Search Flights</h4>
            </div>
            <div class="card-body">
                <form method="GET" class="row">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="col-md-3">
                        <label>From</label>
                        <select name="from" class="form-control">
                            <option value="">Select Origin</option>
                            <option value="Manila" <?php echo isset($_GET['from']) && $_GET['from'] == 'Manila' ? 'selected' : ''; ?>>Manila</option>
                            <option value="Cebu" <?php echo isset($_GET['from']) && $_GET['from'] == 'Cebu' ? 'selected' : ''; ?>>Cebu</option>
                            <option value="Davao" <?php echo isset($_GET['from']) && $_GET['from'] == 'Davao' ? 'selected' : ''; ?>>Davao</option>
                            <option value="Iloilo" <?php echo isset($_GET['from']) && $_GET['from'] == 'Iloilo' ? 'selected' : ''; ?>>Iloilo</option>
                            <option value="Bacolod" <?php echo isset($_GET['from']) && $_GET['from'] == 'Bacolod' ? 'selected' : ''; ?>>Bacolod</option>
                            <option value="Tacloban" <?php echo isset($_GET['from']) && $_GET['from'] == 'Tacloban' ? 'selected' : ''; ?>>Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>To</label>
                        <select name="to" class="form-control">
                            <option value="">Select Destination</option>
                            <option value="Manila" <?php echo isset($_GET['to']) && $_GET['to'] == 'Manila' ? 'selected' : ''; ?>>Manila</option>
                            <option value="Cebu" <?php echo isset($_GET['to']) && $_GET['to'] == 'Cebu' ? 'selected' : ''; ?>>Cebu</option>
                            <option value="Davao" <?php echo isset($_GET['to']) && $_GET['to'] == 'Davao' ? 'selected' : ''; ?>>Davao</option>
                            <option value="Iloilo" <?php echo isset($_GET['to']) && $_GET['to'] == 'Iloilo' ? 'selected' : ''; ?>>Iloilo</option>
                            <option value="Bacolod" <?php echo isset($_GET['to']) && $_GET['to'] == 'Bacolod' ? 'selected' : ''; ?>>Bacolod</option>
                            <option value="Tacloban" <?php echo isset($_GET['to']) && $_GET['to'] == 'Tacloban' ? 'selected' : ''; ?>>Tacloban</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" 
                               value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Search Flights</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Available Flights</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Flight</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Price</th>
                            <th>Available Seats</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($schedule['flight_number']); ?></td>
                            <td><?php echo htmlspecialchars($schedule['location_from']); ?></td>
                            <td><?php echo htmlspecialchars($schedule['location_to']); ?></td>
                            <td><?php echo $schedule['departure_date'] . ' ' . $schedule['departure_time']; ?></td>
                            <td><?php echo $schedule['arrival_date'] . ' ' . $schedule['arrival_time']; ?></td>
                            <td>₱<?php echo number_format($schedule['price'], 2); ?></td>
                            <td id="seats-<?php echo $schedule['schedule_id']; ?>">
                                <?php echo $schedule['available_seats']; ?>
                            </td>
                            <td>
                                <button onclick="bookFlight(<?php echo $schedule['schedule_id']; ?>)"
                                        class="btn btn-primary btn-sm"
                                        id="book-btn-<?php echo $schedule['schedule_id']; ?>"
                                        <?php echo $schedule['available_seats'] == 0 ? 'disabled' : ''; ?>>
                                    <?php echo $schedule['available_seats'] == 0 ? 'Fully Booked' : 'Book Now'; ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function checkSeatAvailability(scheduleId) {
        fetch('check_seats.php?schedule_id=' + scheduleId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('seats-' + scheduleId).textContent = data.available_seats;
                if (data.available_seats == 0) {
                    document.getElementById('book-btn-' + scheduleId).disabled = true;
                    document.getElementById('book-btn-' + scheduleId).textContent = 'Fully Booked';
                }
            });
    }

    // Check every 30 seconds
    setInterval(() => {
        <?php foreach ($schedules as $schedule): ?>
            checkSeatAvailability(<?php echo $schedule['schedule_id']; ?>);
        <?php endforeach; ?>
    }, 30000);

    function bookFlight(scheduleId) {
        if (confirm('Are you sure you want to book this flight?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'book_flight.php';
            
            // Add CSRF token input
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?php echo $_SESSION['csrf_token']; ?>';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'schedule_id';
            input.value = scheduleId;
            
            const submitInput = document.createElement('input');
            submitInput.type = 'hidden';
            submitInput.name = 'book_flight';
            submitInput.value = '1';
            
            form.appendChild(csrfInput);
            form.appendChild(input);
            form.appendChild(submitInput);
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
</body>
</html> 