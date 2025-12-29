<?php
session_start();
require_once '../config/database.php';

// Check if user is manager
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../login.php");
    exit();
}

// Fetch all training profiles
$stmt = $conn->query("SELECT tp.*, u.username, u.email, COALESCE(tp.status, 'inactive') as status 
                      FROM training_profiles tp 
                      JOIN users u ON tp.user_id = u.user_id");
$profiles = $stmt->fetchAll();

// Handle profile updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $stmt = $conn->prepare("UPDATE training_profiles 
                           SET department = ?, position = ?, status = ? 
                           WHERE user_id = ?");
    $stmt->execute([
        $_POST['department'],
        $_POST['position'],
        $_POST['status'],
        $_POST['user_id']
    ]);
    
    header("Location: manage.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Manage Profiles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }

        body {
            background-color: #f8f9fa;
        }

        .breadcrumb {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .page-header {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        .page-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 0;
        }

        .profiles-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            padding: 1.5rem;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .btn-edit {
            background-color: var(--accent-color);
            border: none;
            padding: 0.5rem 1rem;
        }

        .btn-edit:hover {
            background-color: #2980b9;
        }

        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }

        .modal-title {
            font-weight: 500;
        }

        .form-label {
            color: var(--secondary-color);
            font-weight: 500;
        }

        .btn-update {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-update:hover {
            background-color: var(--secondary-color);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .status-active {
            background-color: #27ae60;
            color: white;
        }

        .status-inactive {
            background-color: #95a5a6;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Add Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard_staff.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Manage Profiles</li>
            </ol>
        </nav>

        <!-- Updated Header -->
        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-users-cog me-2"></i>Training Profile Management
            </h2>
        </div>
        
        <!-- Updated Table Section -->
        <div class="profiles-table">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user me-2"></i>Username</th>
                            <th><i class="fas fa-envelope me-2"></i>Email</th>
                            <th><i class="fas fa-building me-2"></i>Department</th>
                            <th><i class="fas fa-briefcase me-2"></i>Position</th>
                            <th><i class="fas fa-toggle-on me-2"></i>Status</th>
                            <th><i class="fas fa-cogs me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($profiles as $profile): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($profile['username']); ?></td>
                            <td><?php echo htmlspecialchars($profile['email']); ?></td>
                            <td><?php echo htmlspecialchars($profile['department']); ?></td>
                            <td><?php echo htmlspecialchars($profile['position']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $profile['status'] === 'active' ? 'status-active' : 'status-inactive'; ?>">
                                    <?php echo ucfirst(htmlspecialchars($profile['status'] ?? 'inactive')); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-edit" data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?php echo $profile['user_id']; ?>">
                                    <i class="fas fa-edit me-1"></i>Edit Profile
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Updated Modal Style -->
    <?php foreach ($profiles as $profile): ?>
    <div class="modal fade" id="editModal<?php echo $profile['user_id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user-edit me-2"></i>Edit Profile: <?php echo htmlspecialchars($profile['username']); ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $profile['user_id']; ?>">
                        
                        <div class="mb-3">
                            <label>Department</label>
                            <input type="text" class="form-control" name="department" 
                                   value="<?php echo htmlspecialchars($profile['department']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label>Position</label>
                            <input type="text" class="form-control" name="position" 
                                   value="<?php echo htmlspecialchars($profile['position']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="active" <?php echo $profile['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $profile['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_profile" class="btn btn-primary btn-update">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 