<?php
session_start();
require_once '../config/database.php';

// Generate CSRF token if it doesn't exist
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Add CSRF protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    exit();
}

// Handle bus actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'delete':
                    // Check if bus is assigned to any trips
                    $stmt = $conn->prepare("SELECT COUNT(*) FROM trips WHERE bus_id = ?");
                    $stmt->execute([$_POST['bus_id']]);
                    if ($stmt->fetchColumn() > 0) {
                        throw new Exception("Cannot delete bus: It has associated trips");
                    }

                    $stmt = $conn->prepare("DELETE FROM buses WHERE bus_id = ?");
                    $stmt->execute([$_POST['bus_id']]);
                    
                    if ($stmt->rowCount() === 0) {
                        throw new Exception("Bus not found or already deleted");
                    }
                    $_SESSION['success'] = "Bus deleted successfully";
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit();
                    break;
                    
                case 'update':
                    // Validate inputs
                    if (empty($_POST['bus_number']) || empty($_POST['capacity'])) {
                        throw new Exception("Bus number and capacity are required");
                    }

                    // Check if bus exists
                    $stmt = $conn->prepare("SELECT bus_id FROM buses WHERE bus_id = ?");
                    $stmt->execute([$_POST['bus_id']]);
                    if (!$stmt->fetch()) {
                        throw new Exception("Bus not found");
                    }

                    // Check if bus number exists for other buses
                    $stmt = $conn->prepare("SELECT bus_id FROM buses WHERE bus_number = ? AND bus_id != ?");
                    $stmt->execute([$_POST['bus_number'], $_POST['bus_id']]);
                    if ($stmt->fetch()) {
                        throw new Exception("Bus number already exists");
                    }

                    // Add validation for capacity
                    if (isset($_POST['capacity']) && (!is_numeric($_POST['capacity']) || $_POST['capacity'] < 1)) {
                        throw new Exception("Invalid capacity value");
                    }

                    // Sanitize bus number
                    $bus_number = filter_var($_POST['bus_number'], FILTER_SANITIZE_STRING);
                    if (empty($bus_number)) {
                        throw new Exception("Invalid bus number");
                    }

                    $stmt = $conn->prepare("UPDATE buses SET 
                        bus_number = ?, 
                        operator_id = ?, 
                        status = ?, 
                        capacity = ?,
                        updated_at = CURRENT_TIMESTAMP
                        WHERE bus_id = ?");
                    
                    $result = $stmt->execute([
                        $_POST['bus_number'],
                        $_POST['operator_id'] ?: null,
                        $_POST['status'],
                        $_POST['capacity'],
                        $_POST['bus_id']
                    ]);

                    if (!$result) {
                        throw new Exception("Failed to update bus");
                    }
                    $_SESSION['success'] = "Bus updated successfully";
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit();
                    break;
            }
        }
    } catch(Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get success/error messages from session
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Fetch buses with operator information
try {
    $stmt = $conn->query("SELECT b.*, u.username as operator_name 
        FROM buses b 
        LEFT JOIN users u ON b.operator_id = u.user_id 
        ORDER BY b.bus_number");
    $buses = $stmt->fetchAll();

    // Fetch operators for dropdown
    $stmt = $conn->query("SELECT user_id, username FROM users WHERE user_type = 'operator'");
    $operators = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching buses: " . $e->getMessage();
    $buses = [];
    $operators = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Manage Buses - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>Manage Buses</h2>
                <button onclick="showAddBusModal()" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Bus
                </button>
            </header>

            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="buses-table">
                <table>
                    <thead>
                        <tr>
                            <th>Bus Number</th>
                            <th>Operator</th>
                            <th>Status</th>
                            <th>Capacity</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($buses as $bus): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                            <td><?php echo htmlspecialchars($bus['operator_name'] ?? 'Unassigned'); ?></td>
                            <td>
                                <span class="status-badge <?php echo $bus['status']; ?>">
                                    <?php echo ucfirst($bus['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $bus['capacity']; ?> passengers</td>
                            <td><?php echo date('M d, Y H:i', strtotime($bus['updated_at'])); ?></td>
                            <td>
                                <button onclick="editBus(<?php echo htmlspecialchars(json_encode($bus)); ?>)" 
                                    class="btn-small btn-edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteBus(<?php echo $bus['bus_id']; ?>)" 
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

    <!-- Add Bus Modal -->
    <div id="addBusModal" class="modal">
        <div class="modal-content">
            <h3>Add New Bus</h3>
            <form method="POST" action="add_bus.php">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group">
                    <label for="add_bus_number">Bus Number *</label>
                    <input type="text" id="add_bus_number" name="bus_number" required 
                        pattern="[A-Za-z0-9-]+" title="Only letters, numbers, and hyphens allowed">
                </div>
                <div class="form-group">
                    <label for="add_operator_id">Operator</label>
                    <select name="operator_id" id="add_operator_id">
                        <option value="">Select Operator</option>
                        <?php foreach($operators as $operator): ?>
                            <option value="<?php echo htmlspecialchars($operator['user_id']); ?>">
                                <?php echo htmlspecialchars($operator['username']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_status">Status *</label>
                    <select name="status" id="add_status" required>
                        <option value="active">Active</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_capacity">Capacity *</label>
                    <input type="number" id="add_capacity" name="capacity" min="1" max="100" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Add Bus</button>
                    <button type="button" onclick="closeModal('addBusModal')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Bus Modal -->
    <div id="editBusModal" class="modal">
        <div class="modal-content">
            <h3>Edit Bus</h3>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="bus_id" id="edit_bus_id">
                <div class="form-group">
                    <label>Bus Number</label>
                    <input type="text" name="bus_number" id="edit_bus_number" required>
                </div>
                <div class="form-group">
                    <label>Operator</label>
                    <select name="operator_id" id="edit_operator_id">
                        <option value="">Select Operator</option>
                        <?php foreach($operators as $operator): ?>
                            <option value="<?php echo $operator['user_id']; ?>">
                                <?php echo htmlspecialchars($operator['username']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_status" required>
                        <option value="active">Active</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Capacity</label>
                    <input type="number" name="capacity" id="edit_capacity" min="1" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Bus</button>
                    <button type="button" onclick="closeModal('editBusModal')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <style>
    .buses-table {
        margin: 20px;
        background: white;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        overflow-x: auto;
    }

    .status-badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 12px;
    }

    .status-badge.active {
        background: #28a745;
        color: white;
    }

    .status-badge.maintenance {
        background: #ffc107;
        color: black;
    }

    .status-badge.inactive {
        background: #dc3545;
        color: white;
    }

    /* Add responsive design improvements */
    @media screen and (max-width: 768px) {
        .buses-table {
            margin: 10px;
        }
        
        .modal-content {
            width: 95%;
            margin: 20px auto;
        }
        
        .btn-small {
            padding: 5px 8px;
        }
    }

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
    .form-group select {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .form-actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }
    </style>

    <script>
    function showAddBusModal() {
        document.getElementById('addBusModal').style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    function editBus(bus) {
        // Sanitize data before inserting into DOM
        const sanitizedBus = {
            bus_id: parseInt(bus.bus_id),
            bus_number: bus.bus_number.replace(/[<>]/g, ''),
            operator_id: parseInt(bus.operator_id) || '',
            status: bus.status.replace(/[<>]/g, ''),
            capacity: parseInt(bus.capacity)
        };
        
        document.getElementById('edit_bus_id').value = sanitizedBus.bus_id;
        document.getElementById('edit_bus_number').value = sanitizedBus.bus_number;
        document.getElementById('edit_operator_id').value = sanitizedBus.operator_id;
        document.getElementById('edit_status').value = sanitizedBus.status;
        document.getElementById('edit_capacity').value = sanitizedBus.capacity;
        document.getElementById('editBusModal').style.display = 'block';
    }

    function deleteBus(busId) {
        if (confirm('Are you sure you want to delete this bus?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="bus_id" value="${busId}">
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

    function validateBusForm(form) {
        const busNumber = form.bus_number.value.trim();
        const capacity = parseInt(form.capacity.value);

        if (busNumber.length < 2) {
            alert('Bus number must be at least 2 characters long');
            return false;
        }

        if (capacity < 1 || capacity > 100) {
            alert('Capacity must be between 1 and 100');
            return false;
        }

        return true;
    }
    </script>
</body>
</html> 