<?php
session_start();
require_once '../config/database.php';

// Add CSRF token generation if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle route actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid request";
        exit();
    }

    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'delete':
                    $stmt = $conn->prepare("DELETE FROM routes WHERE route_id = ?");
                    $stmt->execute([$_POST['route_id']]);
                    $success = "Route deleted successfully";
                    break;
                    
                case 'update':
                    $stmt = $conn->prepare("UPDATE routes SET 
                        route_name = ?, 
                        start_location = ?, 
                        end_location = ?, 
                        description = ? 
                        WHERE route_id = ?");
                    $stmt->execute([
                        trim(strip_tags($_POST['route_name'])),
                        trim(strip_tags($_POST['start_location'])),
                        trim(strip_tags($_POST['end_location'])),
                        trim(strip_tags($_POST['description'])),
                        (int)$_POST['route_id']
                    ]);
                    $success = "Route updated successfully";
                    break;
            }
        }
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch routes
try {
    $stmt = $conn->query("SELECT * FROM routes ORDER BY route_name");
    $routes = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching routes: " . $e->getMessage();
    $routes = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
        border-radius: 5px;
        position: relative;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 60px;
    }

    .form-actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Manage Routes</h2>
                <button onclick="showAddRouteModal()" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Route
                </button>
            </header>

            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="routes-table">
                <table>
                    <thead>
                        <tr>
                            <th>Route Name</th>
                            <th>Start Location</th>
                            <th>End Location</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($routes as $route): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($route['route_name']); ?></td>
                            <td><?php echo htmlspecialchars($route['start_location']); ?></td>
                            <td><?php echo htmlspecialchars($route['end_location']); ?></td>
                            <td><?php echo htmlspecialchars($route['description']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($route['created_at'])); ?></td>
                            <td>
                                <button onclick="editRoute(<?php echo htmlspecialchars(json_encode($route)); ?>)" 
                                    class="btn-small btn-edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteRoute(<?php echo $route['route_id']; ?>)" 
                                    class="btn-small btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add Route Modal -->
    <div id="addRouteModal" class="modal">
        <div class="modal-content">
            <h3>Add New Route</h3>
            <form method="POST" action="add_route.php" id="addRouteForm" onsubmit="return validateRouteForm(this);">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group">
                    <label for="add_route_name">Route Name *</label>
                    <input type="text" id="add_route_name" name="route_name" required 
                        pattern="[A-Za-z0-9\s-]+" title="Only letters, numbers, spaces, and hyphens allowed">
                </div>
                <div class="form-group">
                    <label for="add_start_location">Start Location *</label>
                    <input type="text" id="add_start_location" name="start_location" required>
                </div>
                <div class="form-group">
                    <label for="add_end_location">End Location *</label>
                    <input type="text" id="add_end_location" name="end_location" required>
                </div>
                <div class="form-group">
                    <label for="add_description">Description</label>
                    <textarea id="add_description" name="description" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Add Route</button>
                    <button type="button" onclick="closeModal('addRouteModal')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Route Modal -->
    <div id="editRouteModal" class="modal">
        <div class="modal-content">
            <h3>Edit Route</h3>
            <form method="POST" onsubmit="return validateRouteForm(this);">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="route_id" id="edit_route_id">
                <div class="form-group">
                    <label>Route Name</label>
                    <input type="text" name="route_name" id="edit_route_name" required>
                </div>
                <div class="form-group">
                    <label>Start Location</label>
                    <input type="text" name="start_location" id="edit_start_location" required>
                </div>
                <div class="form-group">
                    <label>End Location</label>
                    <input type="text" name="end_location" id="edit_end_location" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="edit_description" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Route</button>
                    <button type="button" onclick="closeModal('editRouteModal')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function showAddRouteModal() {
        document.getElementById('addRouteModal').style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    function editRoute(route) {
        try {
            document.getElementById('edit_route_id').value = route.route_id;
            document.getElementById('edit_route_name').value = route.route_name;
            document.getElementById('edit_start_location').value = route.start_location;
            document.getElementById('edit_end_location').value = route.end_location;
            document.getElementById('edit_description').value = route.description;
            document.getElementById('editRouteModal').style.display = 'block';
        } catch (error) {
            console.error('Error editing route:', error);
            alert('An error occurred while editing the route');
        }
    }

    function deleteRoute(routeId) {
        if (confirm('Are you sure you want to delete this route?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="route_id" value="${routeId}">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.className === 'modal') {
            event.target.style.display = 'none';
        }
    }

    function validateRouteForm(form) {
        const routeName = form.route_name.value.trim();
        const startLocation = form.start_location.value.trim();
        const endLocation = form.end_location.value.trim();

        if (routeName.length < 3) {
            alert('Route name must be at least 3 characters long');
            return false;
        }

        if (startLocation.length < 2) {
            alert('Start location must be at least 2 characters long');
            return false;
        }

        if (endLocation.length < 2) {
            alert('End location must be at least 2 characters long');
            return false;
        }

        if (startLocation.toLowerCase() === endLocation.toLowerCase()) {
            alert('Start and end locations cannot be the same');
            return false;
        }

        return true;
    }
    </script>
</body>
</html> 