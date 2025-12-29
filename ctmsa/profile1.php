<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    
    // Check if profile exists
    $stmt = $conn->prepare("SELECT * FROM training_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $profile = $stmt->fetch();
    
    if ($profile) {
        // Update existing profile
        $stmt = $conn->prepare("UPDATE training_profiles SET full_name = ?, department = ?, position = ? WHERE user_id = ?");
        $stmt->execute([$full_name, $department, $position, $_SESSION['user_id']]);
    } else {
        // Create new profile
        $stmt = $conn->prepare("INSERT INTO training_profiles (user_id, full_name, department, position) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $full_name, $department, $position]);
    }
    
    $success = "Profile updated successfully!";
}

// Get current profile
$stmt = $conn->prepare("SELECT * FROM training_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTMS - Profile Management</title>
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
        
        .profile-form {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--secondary-color);
        }
        
        .input-group-text {
            background-color: transparent;
            border-right: none;
        }
        
        .form-control {
            border-left: none;
        }
        
        .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
        }
        
        .btn-update {
            background-color: var(--primary-color);
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
        }
        
        .btn-update:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-back {
            background-color: #95a5a6;
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
        }
        
        .btn-back:hover {
            background-color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="page-header">
            <h2 class="page-title">
                <i class="fas fa-user-circle me-2"></i>Profile Management
            </h2>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="profile-form">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-user me-2"></i>Full Name
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="full_name" class="form-control" 
                               value="<?php echo $profile ? htmlspecialchars($profile['full_name']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-building me-2"></i>Department
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                        <input type="text" name="department" class="form-control"
                               value="<?php echo $profile ? htmlspecialchars($profile['department']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-id-badge me-2"></i>Position
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                        <input type="text" name="position" class="form-control"
                               value="<?php echo $profile ? htmlspecialchars($profile['position']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="dashboard_staff.php" class="btn btn-secondary btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                    <button type="submit" class="btn btn-primary btn-update">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 