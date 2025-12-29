<?php
session_start();

// Database connection
$host = 'localhost';  // Database host
$dbname = 'sytem1';   // Database name
$username_db = 'root';  // Database username
$password_db = '0922';  // Database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch employee schedules for the logged-in user
    $stmt = $pdo->prepare("SELECT es.id, u.username, es.time_in, es.time_out, u.created_at
                           FROM employee_schedules es
                           JOIN users u ON es.user_id = u.id
                           WHERE u.role = 'employee'");
    $stmt->execute();
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    // Function to format date
    function formatDate($createdAt) {
        return date("Y-m-d", strtotime($createdAt)); // Format as YYYY-MM-DD
    }

    // Handle form submission for deleting schedule
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_schedule'], $_POST['schedule_id'])) {
        $schedule_id = $_POST['schedule_id'];

        try {
            // Prepare the DELETE statement
            $stmt = $pdo->prepare("DELETE FROM employee_schedules WHERE id = :schedule_id");
            $stmt->execute(['schedule_id' => $schedule_id]);

            // After deletion, refresh the page or redirect to show updated list
            header("Location: display_inout.php"); // Redirect to the current page to update the records
            exit();
        } catch (PDOException $e) {
            echo "Error deleting record: " . $e->getMessage();
        }
    }

    // Handle form submission for updating time_in and time_out
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['time_in'], $_POST['time_out'], $_POST['schedule_id'])) {
        $new_time_in = $_POST['time_in'];
        $new_time_out = $_POST['time_out'];
        $schedule_id = $_POST['schedule_id'];

        // Validate time format
        if (strtotime($new_time_in) && strtotime($new_time_out)) {
            try {
                // Update time_in and time_out in the employee_schedules table
                $stmt = $pdo->prepare("UPDATE employee_schedules SET time_in = :time_in, time_out = :time_out WHERE id = :schedule_id");
                $stmt->execute(['time_in' => $new_time_in, 'time_out' => $new_time_out, 'schedule_id' => $schedule_id]);

                $message = "Time In and Time Out updated successfully!";
                header("Location: display_inout.php");
                exit();
            } catch (PDOException $e) {
                $message = "Error updating records: " . $e->getMessage();
            }
        } else {
            $message = "Please enter valid times.";
        }
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Employee Records</title>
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
            text-transform: uppercase;
        }

        .content h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--seven-orange);
            margin-top: 10px;
            border-radius: 2px;
        }

        /* Table Styling */
        .records-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--seven-orange);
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

        /* Form Controls */
        input[type="time"] {
            padding: 8px 12px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        input[type="time"]:focus {
            border-color: var(--seven-green);
            box-shadow: 0 0 0 3px rgba(0, 129, 97, 0.1);
            outline: none;
        }

        /* Action Buttons */
        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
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

        .btn-update {
            background: var(--seven-green);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Message Styling */
        .message {
            background: #e8f5e9;
            color: var(--seven-green);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--seven-green);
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
        <h2>Employee Records</h2>
        
        <?php if (isset($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="records-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Date</th>
                        <th>Hours Worked</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($schedules)): ?>
                        <?php foreach ($schedules as $schedule): ?>
                            <tr>
                                <td><?= htmlspecialchars($schedule['username']) ?></td>
                                <td><?= (new DateTime($schedule['time_in']))->format('h:i A') ?></td>
                                <td><?= (new DateTime($schedule['time_out']))->format('h:i A') ?></td>
                                <td><?= formatDate($schedule['created_at']) ?></td>
                                <td>
                                    <?php
                                        if ($schedule['time_out']) {
                                            echo calculateHours($schedule['time_in'], $schedule['time_out']) . ' hours';
                                        } else {
                                            echo 'N/A';
                                        }
                                    ?>
                                </td>
                                <td class="actions">
                                    <form action="" method="POST" style="display:inline-flex;gap:10px;align-items:center;">
                                        <input type="hidden" name="schedule_id" value="<?= $schedule['id']; ?>">
                                        <input type="time" name="time_in" value="<?= (new DateTime($schedule['time_in']))->format('H:i') ?>" required>
                                        <input type="time" name="time_out" value="<?= (new DateTime($schedule['time_out']))->format('H:i') ?>" required>
                                        <button type="submit" name="update_schedule" class="btn btn-update">Update</button>
                                        <button type="submit" name="delete_schedule" class="btn btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;padding:20px;">No records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
