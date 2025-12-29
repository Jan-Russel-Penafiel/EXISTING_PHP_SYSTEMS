<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch loan officers for administrator assignment
if ($_SESSION['role'] == 'administrator') {
    $stmt = $conn->query("SELECT user_id, username FROM users WHERE role = 'loan_officer'");
    $loan_officers = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Prepare customer data
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $assigned_officer_id = $_SESSION['role'] == 'administrator' ? 
            $_POST['assigned_officer_id'] : $_SESSION['user_id'];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Email already exists in the system");
        }

        // Insert new customer
        $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone, address, assigned_officer_id) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $phone, $address, $assigned_officer_id]);
        
        $success = "Customer added successfully!";
        
        // Redirect to customers list after successful addition
        header("Location: customers.php?success=1");
        exit();
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Add New Customer</h1>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" class="customer-form">
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="full_name" required 
                               value="<?php echo $_POST['full_name'] ?? ''; ?>"
                               pattern="[A-Za-z\s]+" 
                               title="Please enter a valid name (letters and spaces only)">
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required
                               value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Phone:</label>
                        <input type="tel" name="phone" required
                               value="<?php echo $_POST['phone'] ?? ''; ?>"
                               pattern="[0-9\+\-\s]+" 
                               title="Please enter a valid phone number">
                    </div>
                    
                    <div class="form-group">
                        <label>Address:</label>
                        <textarea name="address" required rows="3"><?php echo $_POST['address'] ?? ''; ?></textarea>
                    </div>
                    
                    <?php if ($_SESSION['role'] == 'administrator'): ?>
                        <div class="form-group">
                            <label>Assign to Loan Officer:</label>
                            <select name="assigned_officer_id" required>
                                <option value="">Select Loan Officer</option>
                                <?php foreach ($loan_officers as $officer): ?>
                                    <option value="<?php echo $officer['user_id']; ?>"
                                            <?php echo (isset($_POST['assigned_officer_id']) && 
                                                      $_POST['assigned_officer_id'] == $officer['user_id']) ? 
                                                      'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($officer['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-actions">
                        <button type="submit" class="button">Add Customer</button>
                        <a href="customers.php" class="button secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html> 