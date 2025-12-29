<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'client') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: view_appointments.php");
    exit();
}

$appointment_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch appointment details
$sql = "SELECT appointments.*, services.name as service_name, services.duration 
        FROM appointments 
        JOIN services ON appointments.service_id = services.id 
        WHERE appointments.id = $appointment_id AND appointments.user_id = $user_id AND appointments.status = 'pending'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: view_appointments.php");
    exit();
}

$appointment = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_date = mysqli_real_escape_string($conn, $_POST['date']);
    $new_time = mysqli_real_escape_string($conn, $_POST['time']);
    
    // Check if the new slot is available
    $check_sql = "SELECT * FROM appointments 
                  WHERE date = '$new_date' AND time = '$new_time' 
                  AND id != $appointment_id AND status != 'cancelled'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
        // Update the appointment
        $update_sql = "UPDATE appointments 
                       SET date = '$new_date', time = '$new_time' 
                       WHERE id = $appointment_id AND user_id = $user_id";
        if (mysqli_query($conn, $update_sql)) {
            $success = "Appointment rescheduled successfully.";
            $appointment['date'] = $new_date;
            $appointment['time'] = $new_time;
        } else {
            $error = "Error rescheduling appointment: " . mysqli_error($conn);
        }
    } else {
        $error = "The selected time slot is not available. Please choose another.";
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
    <title>Reschedule Appointment - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">

</head>
<body>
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
                        <a class="nav-link" href="profile.php">My Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Reschedule Appointment</h2>
        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Current Appointment Details</h5>
                <p class="card-text"><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                <p class="card-text"><strong>Date:</strong> <?php echo $appointment['date']; ?></p>
                <p class="card-text"><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['time'])); ?></p>
            </div>
        </div>

        <form action="" method="post" id="rescheduleForm">
            <div class="mb-3">
                <label for="date" class="form-label">New Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?php echo $appointment['date']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">New Time</label>
                <select class="form-select" id="time" name="time" required>
                    <!-- Time slots will be populated dynamically based on the selected date -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Reschedule Appointment</button>
        </form>

        <a href="appointment_details.php?id=<?php echo $appointment_id; ?>" class="btn btn-secondary mt-3">Back to Appointment Details</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('date');
        const timeSelect = document.getElementById('time');
        const availability = <?php echo json_encode($availability); ?>;
        const appointmentDuration = <?php echo $appointment['duration']; ?>;

        function populateTimeSlots() {
            const selectedDate = new Date(dateInput.value);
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
                    startTime.setMinutes(startTime.getMinutes() + appointmentDuration);
                }
            } else {
                const option = document.createElement('option');
                option.textContent = 'No available time slots';
                timeSelect.appendChild(option);
            }
        }

        dateInput.addEventListener('change', populateTimeSlots);
        populateTimeSlots(); // Populate time slots for the initial date
    });
    </script>
</body>
</html>

