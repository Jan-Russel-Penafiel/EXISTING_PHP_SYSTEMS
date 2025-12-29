<?php
session_start();
require_once 'config/db_connect.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if customer ID is provided
if (!isset($_GET['id'])) {
    header('Location: customers.php');
    exit();
}

$customer_id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $assigned_officer_id = $_SESSION['role'] == 'administrator' ? $_POST['assigned_officer_id'] : $_SESSION['user_id'];

    try {
        $stmt = $conn->prepare("UPDATE customers SET 
            full_name = ?, 
            email = ?, 
            phone = ?, 
            address = ?, 
            assigned_officer_id = ?,
            created_at = CURRENT_TIMESTAMP 
            WHERE customer_id = ?");
            
        $stmt->execute([$full_name, $email, $phone, $address, $assigned_officer_id, $customer_id]);
        
        $_SESSION['success_message'] = "Customer updated successfully!";
        header('Location: customers.php');
        exit();
    } catch (PDOException $e) {
        $error = "Error updating customer: " . $e->getMessage();
    }
}

// Fetch customer data
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

if (!$customer) {
    header('Location: customers.php');
    exit();
}

// For administrators, fetch all loan officers for assignment
$officers = [];
if ($_SESSION['role'] == 'administrator') {
    $stmt = $conn->query("SELECT user_id, username FROM users WHERE role = 'loan_officer'");
    $officers = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Edit Customer</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" 
                           value="<?php echo htmlspecialchars($customer['full_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                </div>

                <?php if ($_SESSION['role'] == 'administrator'): ?>
                    <div class="form-group">
                        <label for="assigned_officer_id">Assigned Loan Officer:</label>
                        <select id="assigned_officer_id" name="assigned_officer_id">
                            <option value="">Select Loan Officer</option>
                            <?php foreach ($officers as $officer): ?>
                                <option value="<?php echo $officer['user_id']; ?>" 
                                    <?php echo $officer['user_id'] == $customer['assigned_officer_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($officer['username']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-actions">
                    <button type="submit" class="button">Update Customer</button>
                    <a href="customers.php" class="button secondary">Cancel</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html> 