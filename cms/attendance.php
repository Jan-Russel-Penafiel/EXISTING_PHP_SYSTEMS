<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch events for dropdown
$stmt = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$events = $stmt->fetchAll();

// If an event is selected, fetch its attendance
$selected_event = null;
$attendees = [];
if (isset($_GET['event_id'])) {
    $stmt = $conn->prepare("
        SELECT ea.*, m.first_name, m.last_name 
        FROM event_attendance ea
        JOIN members m ON ea.member_id = m.id
        WHERE ea.event_id = ?
    ");
    $stmt->execute([$_GET['event_id']]);
    $attendees = $stmt->fetchAll();
    
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$_GET['event_id']]);
    $selected_event = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Tracking - Church Management System</title>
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

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000);
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
        }

        .btn-success {
            background: linear-gradient(45deg, #2E7D32, #1B5E20);
            border: none;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            border: none;
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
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

        .form-select {
            border: 1px solid rgba(114, 47, 55, 0.2);
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(114, 47, 55, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
        
        <div class="cross-decoration">
            <h2>Attendance Tracking</h2>
            <div class="scripture-quote">
                "Not forsaking the assembling of ourselves together." - Hebrews 10:25
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <select name="event_id" class="form-select me-2" required>
                        <option value="">Select Event</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?php echo $event['id']; ?>" 
                                <?php echo (isset($_GET['event_id']) && $_GET['event_id'] == $event['id']) ? 'selected' : ''; ?>>
                                <i class="fas fa-calendar-alt"></i> <?php echo htmlspecialchars($event['title'] . ' - ' . $event['event_date']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>View Attendance
                    </button>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <a href="mark_attendance.php<?php echo isset($_GET['event_id']) ? '?event_id=' . $_GET['event_id'] : ''; ?>" 
                   class="btn btn-success">
                    <i class="fas fa-check-circle me-2"></i>Mark Attendance
                </a>
            </div>
        </div>
        
        <?php if ($selected_event): ?>
            <h4 class="text-primary mb-3">
                <i class="fas fa-calendar-check me-2"></i>
                Attendance for: <?php echo htmlspecialchars($selected_event['title']); ?>
            </h4>
            <p><i class="fas fa-calendar-alt me-2"></i>Date: <?php echo htmlspecialchars($selected_event['event_date']); ?></p>
            
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Member Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendees as $attendee): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($attendee['first_name'] . ' ' . $attendee['last_name']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $attendee['attendance_status'] == 'present' ? 'success' : 
                                        ($attendee['attendance_status'] == 'absent' ? 'danger' : 'warning'); 
                                ?>">
                                    <?php echo ucfirst($attendee['attendance_status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="update_attendance.php?id=<?php echo $attendee['id']; ?>" 
                                   class="btn btn-warning btn-sm">Update</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 