<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: attendance.php");
    exit();
}

$attendance_id = $_GET['id'];

// Fetch attendance record
$stmt = $conn->prepare("
    SELECT ea.*, m.first_name, m.last_name, e.title as event_title, e.event_date
    FROM event_attendance ea
    JOIN members m ON ea.member_id = m.id
    JOIN events e ON ea.event_id = e.id
    WHERE ea.id = ?
");
$stmt->execute([$attendance_id]);
$attendance = $stmt->fetch();

if (!$attendance) {
    header("Location: attendance.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['attendance_status'];
    
    $stmt = $conn->prepare("UPDATE event_attendance SET attendance_status = ? WHERE id = ?");
    try {
        $stmt->execute([$new_status, $attendance_id]);
        $_SESSION['success'] = "Attendance status updated successfully!";
        header("Location: attendance.php?event_id=" . $attendance['event_id']);
        exit();
    } catch(PDOException $e) {
        $error = "Failed to update attendance status. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Attendance - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Update Attendance</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <p><strong>Event:</strong> <?php echo htmlspecialchars($attendance['event_title']); ?></p>
                        <p><strong>Date:</strong> <?php echo htmlspecialchars($attendance['event_date']); ?></p>
                        <p><strong>Member:</strong> <?php echo htmlspecialchars($attendance['first_name'] . ' ' . $attendance['last_name']); ?></p>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="attendance_status" class="form-label">Attendance Status</label>
                                <select class="form-select" id="attendance_status" name="attendance_status" required>
                                    <option value="present" <?php echo $attendance['attendance_status'] == 'present' ? 'selected' : ''; ?>>Present</option>
                                    <option value="absent" <?php echo $attendance['attendance_status'] == 'absent' ? 'selected' : ''; ?>>Absent</option>
                                    <option value="pending" <?php echo $attendance['attendance_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                </select>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Update Status</button>
                                <a href="attendance.php?event_id=<?php echo $attendance['event_id']; ?>" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 