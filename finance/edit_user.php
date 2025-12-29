<?php
session_start();
require_once 'config/db_connect.php';

// Only administrators can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'administrator') {
    header('Location: dashboard.php');
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update') {
        $username = $_POST['username'];
        $role = $_POST['role'];
        
        try {
            // If password is provided, update it; otherwise, only update username and role
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE user_id = ?");
                $stmt->execute([$username, $password, $role, $user_id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE user_id = ?");
                $stmt->execute([$username, $role, $user_id]);
            }
            $success = "User updated successfully!";
        } catch(PDOException $e) {
            $error = "Error updating user: " . $e->getMessage();
        }
    } elseif ($_POST['action'] == 'delete') {
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            header('Location: users.php');
            exit();
        } catch(PDOException $e) {
            $error = "Error deleting user: " . $e->getMessage();
        }
    }
}

// Fetch user data
$stmt = $conn->prepare("SELECT username, role FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: users.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Edit User</h1>
            
            <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            
            <div class="user-form">
                <form method="POST">
                    <input type="hidden" name="action" value="update">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>New Password: (Leave blank to keep current password)</label>
                        <input type="password" name="password">
                    </div>
                    
                    <div class="form-group">
                        <label>Role:</label>
                        <select name="role" required>
                            <option value="loan_officer" <?php echo $user['role'] == 'loan_officer' ? 'selected' : ''; ?>>
                                Loan Officer
                            </option>
                            <option value="administrator" <?php echo $user['role'] == 'administrator' ? 'selected' : ''; ?>>
                                Administrator
                            </option>
                        </select>
                    </div>
                    
                    <button type="submit" class="button">Update User</button>
                </form>

                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" 
                      style="margin-top: 20px;">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="button delete">Delete User</button>
                </form>

                <a href="users.php" class="button" style="margin-top: 20px;">Back to Users List</a>
            </div>
        </main>
    </div>
</body>
</html> 