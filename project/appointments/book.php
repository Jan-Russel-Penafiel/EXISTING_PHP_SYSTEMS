<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$conn = connectDB();

// Fetch available services
$services_query = "SELECT * FROM services";
$services_result = mysqli_query($conn, $services_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $client_id = $_SESSION['user_id'];
    
    // Check if slot is available
    $check_query = "SELECT * FROM appointments WHERE 
                    appointment_date = ? AND 
                    appointment_time = ? AND 
                    status != 'cancelled'";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "ss", $date, $time);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 0) {
        // Insert appointment
        $insert_query = "INSERT INTO appointments (client_id, service_id, appointment_date, appointment_time) 
                        VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "iiss", $client_id, $service_id, $date, $time);
        
        if (mysqli_stmt_execute($stmt)) {
            $appointment_id = mysqli_insert_id($conn);
            header("Location: payment.php?appointment_id=" . $appointment_id);
            exit();
        } else {
            $error = "Booking failed. Please try again.";
        }
    } else {
        $error = "This time slot is already booked. Please choose another time.";
    }
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2>Book an Appointment</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label for="service" class="form-label">Select Service</label>
            <select class="form-select" id="service" name="service_id" required>
                <option value="">Choose a service...</option>
                <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                    <option value="<?php echo $service['id']; ?>">
                        <?php echo $service['name']; ?> - $<?php echo $service['price']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="mb-3">
            <label for="date" class="form-label">Select Date</label>
            <input type="date" class="form-control" id="date" name="date" 
                   min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="time" class="form-label">Select Time</label>
            <select class="form-select" id="time" name="time" required>
                <option value="">Choose a time...</option>
                <?php
                $start_time = strtotime('09:00');
                $end_time = strtotime('17:00');
                $interval = 30 * 60; // 30 minutes
                
                for ($time = $start_time; $time <= $end_time; $time += $interval) {
                    echo '<option value="' . date('H:i:s', $time) . '">' . 
                         date('h:i A', $time) . '</option>';
                }
                ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Book Appointment</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>