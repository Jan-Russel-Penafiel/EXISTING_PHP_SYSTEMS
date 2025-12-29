<?php
session_start();

// Check if session variables are set
if (isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $role = $_SESSION['role'];
} else {
    header("Location: login.php");
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'sytem1';
$username_db = 'root';
$password_db = '0922';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch current status from employee_schedules table
    $stmt = $pdo->prepare("SELECT status, time_in, time_out, shift_day FROM employee_schedules WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    $schedule_data = $stmt->fetch(PDO::FETCH_ASSOC);

    $status = isset($schedule_data['status']) ? $schedule_data['status'] : 'N/A';
    $time_in = isset($schedule_data['time_in']) ? $schedule_data['time_in'] : null;
    $time_out = isset($schedule_data['time_out']) ? $schedule_data['time_out'] : null;
    $shift_day_names = [2 => 'Monday', 3 => 'Tuesday', 4 => 'Wednesday', 5 => 'Thursday', 6 => 'Friday'];
    $shift_day = isset($schedule_data['shift_day']) ? $schedule_data['shift_day'] : 'N/A';
    $shift_day_name = isset($shift_day_names[$shift_day]) ? $shift_day_names[$shift_day] : 'N/A';

    // Function to calculate hours worked
    function calculateHours($timeIn, $timeOut) {
        if (empty($timeIn) || empty($timeOut)) {
            return "Invalid Time";
        }

        try {
            $start = new DateTime($timeIn);
            $end = new DateTime($timeOut);
            if ($end < $start) {
                $end->modify('+1 day');
            }
            $interval = $start->diff($end);
            $hours = $interval->h + ($interval->i / 60);
            return $hours;
        } catch (Exception $e) {
            return "Error";
        }
    }

    $worked_hours = calculateHours($time_in, $time_out);

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['time_in'], $_POST['time_out'])) {
        $new_time_in = $_POST['time_in'];
        $new_time_out = $_POST['time_out'];

        if (strtotime($new_time_in) && strtotime($new_time_out)) {
            $stmt = $pdo->prepare("UPDATE employee_schedules SET time_in = :time_in, time_out = :time_out WHERE user_id = :user_id");
            $stmt->execute(['time_in' => $new_time_in, 'time_out' => $new_time_out, 'user_id' => $user_id]);
            $message = "Time In and Time Out updated successfully!";
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Please enter valid times.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['overtime_hours'])) {
        $overtime_hours = $_POST['overtime_hours'];

        if ($overtime_hours > 0) {
            $stmt = $pdo->prepare("INSERT INTO overtime (user_id, overtime_hours, date) VALUES (:user_id, :overtime_hours, NOW())");
            $stmt->execute(['user_id' => $user_id, 'overtime_hours' => $overtime_hours]);
            $message = "Overtime hours submitted successfully!";
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Please enter a valid number of overtime hours.";
        }
    }

    $stmt = $pdo->prepare("SELECT overtime_hours, date FROM overtime WHERE user_id = :user_id ORDER BY date DESC");
    $stmt->execute(['user_id' => $user_id]);
    $overtime_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --seven-green: #008161;
            --seven-orange: #FF7A00;
            --seven-red: #ED1C24;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, var(--seven-green) 0%, #004c39 100%);
            min-height: 100vh;
        }

        .content {
            background-color: rgba(255, 255, 255, 0.98);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.25),
                0 0 0 3px rgba(255, 122, 0, 0.5),
                0 0 0 6px rgba(0, 129, 97, 0.3);
            backdrop-filter: blur(10px);
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            color: var(--seven-green);
            font-weight: 800;
            text-transform: uppercase;
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--seven-orange);
            margin: 0.5rem auto;
            border-radius: 2px;
        }

        h3 {
            color: var(--seven-green);
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .status, .time-info, .overtime-form, .overtime-records, .time-edit-form {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(0, 129, 97, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .status:hover, .time-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 129, 97, 0.2);
        }

        input[type="number"], input[type="time"] {
            padding: 12px 20px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-right: 15px;
            width: 180px;
        }

        input[type="number"]:focus, input[type="time"]:focus {
            border-color: var(--seven-green);
            box-shadow: 0 0 0 4px rgba(0, 129, 97, 0.1);
            outline: none;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, var(--seven-green) 0%, #004c39 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 129, 97, 0.3);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: var(--seven-green);
            color: white;
            padding: 15px;
            font-weight: 600;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .logout-link {
            display: inline-block;
            width: 100%;
            text-align: center;
            margin-top: 30px;
        }

        .logout-link a {
            background: var(--seven-red);
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logout-link a:hover {
            background: #d1171e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(237, 28, 36, 0.3);
        }

        /* Add 7-Eleven logo at the top */
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            max-width: 200px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="content">
        <!-- Add logo container below content div -->
        <div class="logo-container">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/40/7-eleven_logo.svg/200px-7-eleven_logo.svg.png" 
                 alt="7-Eleven Logo">
        </div>
        
        <h2>Welcome, <?= htmlspecialchars($username); ?>!</h2>
        
        <!-- Status Card -->
        <div class="status">
            <h3>Status</h3>
            <p><strong>Shift Day:</strong> <?= $shift_day_name; ?></p>
            <p><strong>Status:</strong> <?= $status; ?></p>
        </div>

        <!-- Time Info -->
        <div class="time-info">
            <h3>Time In and Time Out</h3>
            <p><strong>Time In:</strong> <?= isset($time_in) ? date('h:i A', strtotime($time_in)) : 'N/A'; ?></p>
            <p><strong>Time Out:</strong> <?= isset($time_out) ? date('h:i A', strtotime($time_out)) : 'N/A'; ?></p>
            <p><strong>Hours Worked:</strong> <?= $worked_hours; ?> hours</p>
        </div>
    <!-- Time Edit Form -->
    <div class="time-edit-form">
            <h3>Edit Time In and Time Out</h3>
            <form method="POST">
                <input type="time" name="time_in" required>
                <input type="time" name="time_out" required>
                <input type="submit" value="Update Time">
            </form>
        </div>
        <!-- Overtime Form -->
      

        <!-- Overtime Records -->
        <div class="overtime-records">
            <h3>Your Overtime Records</h3>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Overtime Hours</th>
                </tr>
                <?php foreach ($overtime_data as $overtime): ?>
                    <tr>
                        <td><?= date('Y-m-d', strtotime($overtime['date'])); ?></td>
                        <td><?= htmlspecialchars($overtime['overtime_hours']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="overtime-form">
            <h3>Submit Overtime Hours</h3>
            <form method="POST">
                <input type="number" name="overtime_hours" placeholder="Overtime Hours" min="1" required>
                <input type="submit" value="Submit Overtime">
            </form>
        </div>

        <p class="logout-link"><a href="logout.php">Logout</a></p>
    </div>
    
  
</body>
</html>
