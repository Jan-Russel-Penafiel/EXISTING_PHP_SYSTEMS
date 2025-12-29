<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all members
$stmt = $conn->query("SELECT id, first_name, last_name FROM members ORDER BY first_name");
$members = $stmt->fetchAll();

// Fetch events for dropdown if not already selected
if (!isset($_GET['event_id'])) {
    $stmt = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $attendance_data = $_POST['attendance'];
    
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("INSERT INTO event_attendance (event_id, member_id, attendance_status) 
                               VALUES (?, ?, ?) 
                               ON DUPLICATE KEY UPDATE attendance_status = ?");
        
        foreach ($attendance_data as $member_id => $status) {
            $stmt->execute([$event_id, $member_id, $status, $status]);
        }
        
        $conn->commit();
        $_SESSION['success'] = "Attendance marked successfully!";
        header("Location: attendance.php?event_id=" . $event_id);
        exit();
    } catch(PDOException $e) {
        $conn->rollBack();
        $error = "Failed to mark attendance. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #722F37;
            --secondary-color: #B8860B;
            --accent-color: #D4AF37;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('assets/images/church-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Lato', sans-serif;
        }

        .container {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            border: none;
            margin-top: 2rem;
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table th {
            font-family: 'Cinzel', serif;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000);
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
        }

        .btn-secondary {
            background: linear-gradient(45deg, #666, #444);
            border: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .form-select {
            border: 1px solid rgba(114, 47, 55, 0.2);
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(114, 47, 55, 0.25);
        }

        .cross-decoration {
            text-align: center;
            margin-bottom: 2rem;
        }

        .cross-decoration::before {
            content: '✟';
            font-size: 2rem;
            color: var(--accent-color);
            display: block;
            margin-bottom: 1rem;
        }

        .scripture-quote {
            font-style: italic;
            text-align: center;
            color: #666;
            margin: 1.5rem 0;
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            background: rgba(216, 175, 55, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
        
        <div class="cross-decoration">
            <h2>Mark Attendance</h2>
            <div class="scripture-quote">
                "For where two or three gather in my name, there am I with them." - Matthew 18:20
            </div>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <?php if (!isset($_GET['event_id'])): ?>
                <div class="mb-4">
                    <label for="event_id" class="form-label">
                        <i class="fas fa-calendar-alt me-2"></i>Select Event
                    </label>
                    <select name="event_id" class="form-select" required>
                        <option value="">Choose Event</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?php echo $event['id']; ?>">
                                <?php echo htmlspecialchars($event['title'] . ' - ' . $event['event_date']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($_GET['event_id']); ?>">
            <?php endif; ?>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Member Name</th>
                        <th><i class="fas fa-check-circle me-2"></i>Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></td>
                            <td>
                                <select name="attendance[<?php echo $member['id']; ?>]" class="form-select">
                                    <option value="present">Present</option>
                                    <option value="absent">Absent</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Attendance
                </button>
                <a href="attendance.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>