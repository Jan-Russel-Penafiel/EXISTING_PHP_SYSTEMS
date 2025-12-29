<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'client') {
    header("Location: login.php");
    exit();
}

// Fetch available services
$services_sql = "SELECT * FROM services";
$services_result = mysqli_query($conn, $services_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);

    // Check if the slot is available
    $check_sql = "SELECT * FROM appointments WHERE date = '$date' AND time = '$time' AND status != 'cancelled'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO appointments (user_id, service_id, date, time) VALUES ($user_id, $service_id, '$date', '$time')";
        if (mysqli_query($conn, $sql)) {
            $success = "Appointment booked successfully!";
        } else {
            $error = "Error booking appointment: " . mysqli_error($conn);
        }
    } else {
        $error = "This time slot is already booked. Please choose another.";
    }
}

// Fetch availability
$availability_sql = "SELECT * FROM availability ORDER BY day_of_week";
$availability_result = mysqli_query($conn, $availability_sql);
$availability = [];
while ($row = mysqli_fetch_assoc($availability_result)) {
    $availability[$row['day_of_week']] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">

</head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="client_dashboard.php">Client Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Book Appointment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_appointments.php">View Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">My Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<body>
    <div class="container mt-5">
        <h2>Book an Appointment</h2>
        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="bookingForm">
            <div class="mb-3">
                <label for="service_id" class="form-label">Service</label>
                <select class="form-select" id="service_id" name="service_id" required>
                    <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                        <option value="<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['name']); ?> - ₱<?php echo htmlspecialchars($service['price']); ?> <?php echo htmlspecialchars($service['duration']); ?> Minutes</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">Time</label>
                <select class="form-select" id="time" name="time" required>
                    <!-- Time slots will be populated dynamically based on the selected date -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Book Appointment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('date');
        const timeSelect = document.getElementById('time');
        const availability = <?php echo json_encode($availability); ?>;

        dateInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const dayOfWeek = selectedDate.getDay();
            
            timeSelect.innerHTML = '';

            if (availability[dayOfWeek]) {
                const startTime = new Date(`2000-01-01T${availability[dayOfWeek].start_time}`);
                const endTime = new Date(`2000-01-01T${availability[dayOfWeek].end_time}`);

                while (startTime < endTime) {
                    const option = document.createElement('option');
                    option.value = startTime.toTimeString().slice(0, 5);
                    option.textContent = startTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    timeSelect.appendChild(option);
                    startTime.setMinutes(startTime.getMinutes() + 30);
                }
            } else {
                const option = document.createElement('option');
                option.textContent = 'No available time slots';
                timeSelect.appendChild(option);
            }
        });
    });
    </script>
</body>
</html>

