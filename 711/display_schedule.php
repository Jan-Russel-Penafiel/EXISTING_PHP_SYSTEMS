<?php
// Database connection
$host = "localhost"; // Change if necessary
$dbname = "sytem1"; // Replace with your database name
$user = "root"; // Replace with your database username
$password = "0922"; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
if (isset($_GET['user_id']) && isset($_GET['shift_day'])) {
    $user_id = $_GET['user_id'];
    $shift_day = $_GET['shift_day'];

    // Prepare the DELETE query
    $stmt = $pdo->prepare("DELETE FROM employee_schedules WHERE user_id = :user_id AND shift_day = :shift_day");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':shift_day', $shift_day);

    // Execute the query and check for success
    if ($stmt->execute()) {
        echo "<script>alert('Schedule deleted successfully.');</script>";
    } else {
        echo "<script>alert('Failed to delete schedule.');</script>";
    }
}
// Function to get schedules for a specific day (Monday to Friday)
function getSchedulesByDay($pdo, $dayOfWeek) {
    $stmt = $pdo->prepare("SELECT users.username, users.role, employee_schedules.time_in, employee_schedules.time_out, employee_schedules.user_id 
                           FROM users 
                           JOIN employee_schedules ON users.id = employee_schedules.user_id
                           WHERE users.role = 'employee' AND employee_schedules.shift_day = :dayOfWeek");
    $stmt->bindParam(':dayOfWeek', $dayOfWeek, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to calculate hours worked
function calculateHours($timeIn, $timeOut) {
    if (empty($timeIn) || empty($timeOut)) {
        return "Invalid Time";
    }

    try {
        $start = new DateTime($timeIn);
        $end = new DateTime($timeOut);
        if ($end < $start) {
            // If time_out is earlier than time_in, assume it is the next day
            $end->modify('+1 day');
        }
        $interval = $start->diff($end);
        $hours = $interval->h + ($interval->i / 60);
        return $hours; // Return as numeric value
    } catch (Exception $e) {
        return "Error";
    }
}

// Handle adding or updating schedules
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_schedule'])) {
    $user_id = $_POST['user_id'];
    $shift_day = $_POST['shift_day'];
    $time_in = $_POST['time_in'];
    $time_out = $_POST['time_out'];
    
    // Check if schedule already exists for the user, day, and time-in & time-out
    $stmt = $pdo->prepare("SELECT id FROM employee_schedules WHERE user_id = :user_id AND shift_day = :shift_day AND time_in = :time_in AND time_out = :time_out");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':shift_day', $shift_day);
    $stmt->bindParam(':time_in', $time_in);
    $stmt->bindParam(':time_out', $time_out);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // Schedule already exists, don't insert duplicate
        echo "<script>alert('This schedule already exists!');</script>";
    } else {
        // Check if a schedule exists for the user on the given day, without matching time
        $stmt = $pdo->prepare("SELECT id FROM employee_schedules WHERE user_id = :user_id AND shift_day = :shift_day");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':shift_day', $shift_day);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Update existing schedule
            $updateStmt = $pdo->prepare("UPDATE employee_schedules SET time_in = :time_in, time_out = :time_out WHERE user_id = :user_id AND shift_day = :shift_day");
            $updateStmt->bindParam(':user_id', $user_id);
            $updateStmt->bindParam(':shift_day', $shift_day);
            $updateStmt->bindParam(':time_in', $time_in);
            $updateStmt->bindParam(':time_out', $time_out);
            $updateStmt->execute();
        } else {
            // Insert new schedule
            $insertStmt = $pdo->prepare("INSERT INTO employee_schedules (user_id, shift_day, time_in, time_out) VALUES (:user_id, :shift_day, :time_in, :time_out)");
            $insertStmt->bindParam(':user_id', $user_id);
            $insertStmt->bindParam(':shift_day', $shift_day);
            $insertStmt->bindParam(':time_in', $time_in);
            $insertStmt->bindParam(':time_out', $time_out);
            $insertStmt->execute();
        }

        // Redirect to the same page to prevent resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Fetch schedules for Monday to Friday
$schedulesByDay = [];
for ($day = 2; $day <= 6; $day++) { // 2=Monday, 6=Friday
    $schedulesByDay[$day] = getSchedulesByDay($pdo, $day);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Weekly Schedule</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --seven-green: #008161;
            --seven-orange: #FF7A00;
            --seven-red: #ED1C24;
            --dark-green: #004c39;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            background: #f5f5f5;
        }

        /* Updated Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--seven-green) 0%, var(--dark-green) 100%);
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header img {
            max-width: 150px;
            margin-bottom: 15px;
        }

        .sidebar h2 {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            padding: 0;
            margin: 5px 15px;
        }

        .sidebar ul li a {
            padding: 12px 20px;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        /* Content Area */
        .content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
        }

        .content h2 {
            color: var(--seven-green);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 30px;
        }

        /* Form Container */
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--seven-orange);
        }

        .form-container h3 {
            color: var(--seven-green);
            margin-top: 0;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .form-container form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .form-container select,
        .form-container input {
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-container select:focus,
        .form-container input:focus {
            border-color: var(--seven-green);
            box-shadow: 0 0 0 4px rgba(0, 129, 97, 0.1);
            outline: none;
        }

        .form-container button {
            background: linear-gradient(135deg, var(--seven-green) 0%, var(--dark-green) 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-container button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 129, 97, 0.2);
        }

        /* Schedule Tables */
        .day-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .day-section h3 {
            color: var(--seven-green);
            margin-top: 0;
            font-size: 1.3rem;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
        }

        th {
            background: var(--seven-green);
            color: white;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-align: center;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: center;

        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Delete Link */
        .delete-link {
            color: var(--seven-red);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .delete-link:hover {
            color: #d1171e;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-delete {
            background: var(--seven-red);
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/40/7-eleven_logo.svg/200px-7-eleven_logo.svg.png" 
                 alt="7-Eleven Logo">
            <h2>Admin Portal</h2>
        </div>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-home"></i>Dashboard</a></li>
            <li><a href="display_schedule.php"><i class="fas fa-calendar-alt"></i>Schedule</a></li>
            <li><a href="display_users.php"><i class="fas fa-users"></i>Employees</a></li>
            <li><a href="display_inout.php"><i class="fas fa-clock"></i>IN & OUT</a></li>
            <li><a href="display_absent.php"><i class="fas fa-user-times"></i>Absences</a></li>
            <li><a href="display_overtime.php"><i class="fas fa-business-time"></i>Overtimes</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <h2>Weekly Schedule (Monday to Friday)</h2>
        
        <!-- Add/Update Schedule Form -->
        <div class="form-container">
            <h3>Manage Employee Schedule</h3>
            <form method="POST" action="">
                <select name="user_id" required>
                    <option value="">Select Employee</option>
                    <?php
                    // Fetch all employees
                    $stmt = $pdo->prepare("SELECT id, username FROM users WHERE role = 'employee'");
                    $stmt->execute();
                    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($employees as $employee):
                    ?>
                        <option value="<?= $employee['id'] ?>"><?= htmlspecialchars(string: $employee['username']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="shift_day" required>
                    <option value="">Select Day</option>
                    <option value="2">Monday</option>
                    <option value="3">Tuesday</option>
                    <option value="4">Wednesday</option>
                    <option value="5">Thursday</option>
                    <option value="6">Friday</option>
                </select>
                <input type="time" name="time_in" required>
                <input type="time" name="time_out" required>
                <button type="submit" name="submit_schedule">Save Schedule</button>
            </form>
        </div>

        <!-- Display the schedules for each day -->
        <?php
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        for ($day = 2; $day <= 6; $day++): ?>
            <div class="day-section">
                <h3><?= $daysOfWeek[$day - 2] ?></h3>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Total Hours</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($schedulesByDay[$day])): ?>
                            <?php foreach ($schedulesByDay[$day] as $schedule): ?>
                                <tr>
                                    <td><?= htmlspecialchars($schedule['username']) ?></td>
                                    <td>
    <?= (new DateTime($schedule['time_in']))->format('h:i A') ?>
</td>
<td>
    <?= (new DateTime($schedule['time_out']))->format('h:i A') ?>
</td>
                                    <td><?= calculateHours($schedule['time_in'], $schedule['time_out']) ?> hours</td>
                                    <td><a href="?user_id=<?= $schedule['user_id'] ?>&shift_day=<?= $day ?>" class="btn btn-delete">Delete</a></td>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No schedules for <?= $daysOfWeek[$day - 2] ?>.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endfor; ?>
    </div>
</body>
</html>
