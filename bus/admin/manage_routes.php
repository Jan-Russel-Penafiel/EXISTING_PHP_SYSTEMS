<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $sql = "INSERT INTO routes (route_name, start_location, end_location) 
                        VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", 
                    $_POST['route_name'],
                    $_POST['start_location'],
                    $_POST['end_location']
                );
                $stmt->execute();
                break;
                
            case 'update':
                $sql = "UPDATE routes 
                        SET route_name = ?, start_location = ?, end_location = ? 
                        WHERE route_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi",
                    $_POST['route_name'],
                    $_POST['start_location'],
                    $_POST['end_location'],
                    $_POST['route_id']
                );
                $stmt->execute();
                break;
        }
    }
}

// Fetch all routes
$routes = $conn->query("SELECT * FROM routes ORDER BY route_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Manage Routes</h2>
        
        <!-- Add Route Form -->
        <form method="POST" class="mb-4">
            <input type="hidden" name="action" value="add">
            <div class="row">
                <div class="col">
                    <input type="text" name="route_name" class="form-control" placeholder="Route Name" required>
                </div>
                <div class="col">
                    <input type="text" name="start_location" class="form-control" placeholder="Start Location" required>
                </div>
                <div class="col">
                    <input type="text" name="end_location" class="form-control" placeholder="End Location" required>
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-primary">Add Route</button>
                </div>
            </div>
        </form>
        
        <!-- Routes Table -->
        <table class="table">
            <thead>
                <tr>
                    <th>Route Name</th>
                    <th>Start Location</th>
                    <th>End Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($route = $routes->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($route['route_name']); ?></td>
                    <td><?php echo htmlspecialchars($route['start_location']); ?></td>
                    <td><?php echo htmlspecialchars($route['end_location']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary edit-route" 
                                data-route-id="<?php echo $route['route_id']; ?>">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger delete-route" 
                                data-route-id="<?php echo $route['route_id']; ?>">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html> 