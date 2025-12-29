<?php
session_start();
require_once '../config/database.php';


// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        switch ($_POST['setting_type']) {
            case 'profile':
                $stmt = $conn->prepare("UPDATE users SET 
                    username = ?, 
                    email = ? 
                    WHERE user_id = ?");
                $stmt->execute([
                    $_POST['username'],
                    $_POST['email'],
                    $_SESSION['user_id']
                ]);
                $success = "Profile updated successfully";
                break;

            case 'password':
                if ($_POST['new_password'] !== $_POST['confirm_password']) {
                    throw new Exception("New passwords do not match");
                }
                
                $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
                
                if (!password_verify($_POST['current_password'], $user['password'])) {
                    throw new Exception("Current password is incorrect");
                }
                
                $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $stmt->execute([$new_password, $_SESSION['user_id']]);
                $success = "Password updated successfully";
                break;

            case 'system':
                // Update system settings in a settings table
                foreach ($_POST['settings'] as $key => $value) {
                    $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) 
                        VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                    $stmt->execute([$key, $value, $value]);
                }
                $success = "System settings updated successfully";
                break;
        }
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}

// Fetch current user data
try {
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    // Fetch system settings
    $stmt = $conn->query("SELECT * FROM system_settings");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch(PDOException $e) {
    $error = "Error fetching settings: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'admin_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>System Settings</h2>
            </header>

            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="settings-grid">
                <!-- Profile Settings -->
                <div class="settings-card">
                    <h3>Profile Settings</h3>
                    <form method="POST">
                        <input type="hidden" name="setting_type" value="profile">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <button type="submit" class="btn-primary">Update Profile</button>
                    </form>
                </div>

                <!-- Password Settings -->
                <div class="settings-card">
                    <h3>Change Password</h3>
                    <form method="POST">
                        <input type="hidden" name="setting_type" value="password">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn-primary">Change Password</button>
                    </form>
                </div>

                <!-- System Settings -->
                <div class="settings-card full-width">
                    <h3>System Settings</h3>
                    <form method="POST">
                        <input type="hidden" name="setting_type" value="system">
                        <div class="form-group">
                            <label>System Name</label>
                            <input type="text" name="settings[system_name]" 
                                value="<?php echo htmlspecialchars($settings['system_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Contact Email</label>
                            <input type="email" name="settings[contact_email]" 
                                value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Maintenance Mode</label>
                            <select name="settings[maintenance_mode]">
                                <option value="0" <?php echo ($settings['maintenance_mode'] ?? '') == '0' ? 'selected' : ''; ?>>Off</option>
                                <option value="1" <?php echo ($settings['maintenance_mode'] ?? '') == '1' ? 'selected' : ''; ?>>On</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary">Update System Settings</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <style>
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin: 20px;
    }

    .settings-card {
        background: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .full-width {
        grid-column: 1 / -1;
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

    .btn-primary {
        background: #4e73df;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #2e59d9;
    }
    </style>
</body>
</html> 