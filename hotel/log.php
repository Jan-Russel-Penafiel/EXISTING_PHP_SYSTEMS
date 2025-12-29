<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '0922', 'hotel_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch staff members for the selection dropdown
$staff_result = $conn->query("SELECT * FROM staff");

// Define available tasks
$tasks = ['Clean Room', 'Restock Supplies', 'Laundry', 'Maintenance', 'Check Inventory'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $time_in = $_POST['time_in'];
    $time_out = $_POST['time_out'];
    $task = $_POST['task'];
    $room_number = $_POST['room_number'];
    $staff_id = $_POST['staff_id'];

    if (isset($time_in) && isset($time_out) && !empty($time_in) && !empty($time_out)) {
        try {
            $datetime1 = new DateTime($time_in);
            $datetime2 = new DateTime($time_out);
            if ($datetime1 > $datetime2) {
                echo "Error: Time Out must be after Time In.";
            } else {
                $interval = $datetime1->diff($datetime2);
                $total_hours = $interval->h + ($interval->i / 60);

                // Check if the user exists
                $user_check = $conn->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
                $user_check->bind_param("i", $user_id);
                $user_check->execute();
                $user_check->bind_result($user_exists);
                $user_check->fetch();
                $user_check->close();

                if ($user_exists == 0) {
                    echo "Error: User ID does not exist.";
                    return;
                }

                try {
                    $stmt = $conn->prepare("INSERT INTO housekeeping_logs (user_id, time_in, time_out, task, room_number, staff_id) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("issssi", $user_id, $time_in, $time_out, $task, $room_number, $staff_id);
                    $stmt->execute();
                    echo "Log added successfully. Total hours: " . $total_hours;
                } catch (mysqli_sql_exception $e) {
                    echo "Error: " . $e->getMessage();
                }
            }
        } catch (Exception $e) {
            echo "Error: Invalid time format.";
        }
    } else {
        echo "Error: Time In and Time Out must be provided.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log Tasks</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Log Tasks</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="time_in">Time In:</label>
            <input type="time" class="form-control" name="time_in" required>
        </div>
        <div class="form-group">
            <label for="time_out">Time Out:</label>
            <input type="time" class="form-control" name="time_out" required>
        </div>
        <div class="form-group">
            <label for="task">Task:</label>
            <select class="form-control" name="task" required>
                <option value="">Select Task</option>
                <?php foreach ($tasks as $task_option): ?>
                    <option value="<?php echo $task_option; ?>"><?php echo $task_option; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="room_number">Room Number:</label>
            <input type="number" class="form-control" name="room_number" required>
        </div>
        <div class="form-group">
            <label for="staff_id">Assign Staff:</label>
            <select class="form-control" name="staff_id" required>
                <option value="">Select Staff</option>
                <?php while ($row = $staff_result->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Log Task</button>
    </form>
</div>
</body>
</html>