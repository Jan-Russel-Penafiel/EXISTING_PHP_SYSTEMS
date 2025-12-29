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

    // Fetch overtime records for all employees, including the overtime id
    $stmt = $pdo->prepare("SELECT o.id, u.username, o.overtime_hours, o.date FROM overtime o
                           JOIN users u ON o.user_id = u.id
                           WHERE u.role = 'employee'
                           ORDER BY o.date DESC");
    $stmt->execute();
    $overtime_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Handle overtime deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_overtime'], $_POST['overtime_id'])) {
    $overtime_id = $_POST['overtime_id']; // Get the overtime record ID

    try {
        // Prepare the DELETE statement
        $stmt = $pdo->prepare("DELETE FROM overtime WHERE id = :overtime_id");
        $stmt->execute(['overtime_id' => $overtime_id]);

        // After deletion, redirect to the current page to refresh the data
        header("Location: display_overtime.php"); // Reload the page to update the record list
        exit();
    } catch (PDOException $e) {
        echo "Error deleting record: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Eleven Employee Overtime Records</title>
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

        /* Records Container */
        .records-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--seven-orange);
        }

        /* Table Styling */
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

        /* Delete Button */
        .btn-delete {
            background: var(--seven-red);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(237, 28, 36, 0.2);
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
        }

        .summary-card i {
            font-size: 2rem;
            color: var(--seven-orange);
            margin-bottom: 10px;
        }

        .summary-card h3 {
            color: var(--seven-green);
            margin: 0;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .summary-card p {
            color: #666;
            margin: 5px 0 0;
            font-size: 0.9rem;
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
        <h2>Employee Overtime Records</h2>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <i class="fas fa-clock"></i>
                <h3><?= count($overtime_data) ?></h3>
                <p>Total Overtime Records</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-business-time"></i>
                <h3><?= array_sum(array_column($overtime_data, 'overtime_hours')) ?></h3>
                <p>Total Overtime Hours</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-users"></i>
                <h3><?= count(array_unique(array_column($overtime_data, 'username'))) ?></h3>
                <p>Employees with Overtime</p>
            </div>
        </div>
        
        <div class="records-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Overtime Hours</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($overtime_data)): ?>
                        <?php foreach ($overtime_data as $data): ?>
                            <tr>
                                <td><?= htmlspecialchars($data['username']) ?></td>
                                <td><?= htmlspecialchars($data['overtime_hours']) ?> hours</td>
                                <td><?= date('F j, Y', strtotime($data['date'])) ?></td>
                                <td>
                                    <form action="" method="POST" style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this overtime record?');">
                                        <input type="hidden" name="overtime_id" value="<?= $data['id']; ?>">
                                        <button type="submit" name="delete_overtime" class="btn-delete">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;padding:20px;">No overtime records available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>