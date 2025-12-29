<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_availability'])) {
        $day = mysqli_real_escape_string($conn, $_POST['day']);
        $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
        $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);

        $sql = "INSERT INTO availability (day_of_week, start_time, end_time) VALUES ($day, '$start_time', '$end_time')";
        if (mysqli_query($conn, $sql)) {
            $success = "Availability added successfully.";
        } else {
            $error = "Error adding availability: " . mysqli_error($conn);
        }
    } elseif (isset($_POST['update_availability'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
        $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);

        $sql = "UPDATE availability SET start_time = '$start_time', end_time = '$end_time' WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $success = "Availability updated successfully.";
        } else {
            $error = "Error updating availability: " . mysqli_error($conn);
        }
    } elseif (isset($_POST['delete_availability'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);

        $sql = "DELETE FROM availability WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $success = "Availability deleted successfully.";
        } else {
            $error = "Error deleting availability: " . mysqli_error($conn);
        }
    }
}

// Fetch current availability
$sql = "SELECT * FROM availability ORDER BY day_of_week, start_time";
$result = mysqli_query($conn, $sql);
$availability = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Availability - Online Appointment and Scheduling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                        <a class="nav-link" href="manage_availability.php">Manage Availability</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_services.php">Manage Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_appointments.php">Manage Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_clients.php">Manage Clients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Manage Availability</h2>
        <?php 
        if (isset($error)) echo "<p class='text-danger'>$error</p>";
        if (isset($success)) echo "<p class='text-success'>$success</p>";
        ?>

        <h3>Add New Availability</h3>
        <form action="" method="post" class="mb-4">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="day" class="form-label">Day</label>
                    <select name="day" id="day" class="form-select" required>
                        <?php foreach ($days as $index => $day): ?>
                            <option value="<?php echo $index; ?>"><?php echo $day; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" name="add_availability" class="btn btn-primary w-100">Add Availability</button>
                </div>
            </div>
        </form>

        <h3>Current Availability</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($availability as $slot): ?>
                    <tr>
                        <td><?php echo $days[$slot['day_of_week']]; ?></td>
                        <td><?php echo date('h:i A', strtotime($slot['start_time'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($slot['end_time'])); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $slot['id']; ?>">
                                Edit
                            </button>
                            <form action="" method="post" class="d-inline">
                                <input type="hidden" name="id" value="<?php echo $slot['id']; ?>">
                                <button type="submit" name="delete_availability" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this availability slot?')">Delete</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $slot['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $slot['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel<?php echo $slot['id']; ?>">Edit Availability</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="post">
                                        <input type="hidden" name="id" value="<?php echo $slot['id']; ?>">
                                        <div class="mb-3">
                                            <label for="edit_start_time<?php echo $slot['id']; ?>" class="form-label">Start Time</label>
                                            <input type="time" name="start_time" id="edit_start_time<?php echo $slot['id']; ?>" class="form-control" value="<?php echo $slot['start_time']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit_end_time<?php echo $slot['id']; ?>" class="form-label">End Time</label>
                                            <input type="time" name="end_time" id="edit_end_time<?php echo $slot['id']; ?>" class="form-control" value="<?php echo $slot['end_time']; ?>" required>
                                        </div>
                                        <button type="submit" name="update_availability" class="btn btn-primary">Save Changes</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

