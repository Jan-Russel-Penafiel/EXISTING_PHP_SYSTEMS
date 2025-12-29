<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch customers based on user role
if ($_SESSION['role'] == 'administrator') {
    $stmt = $conn->query("SELECT c.*, u.username as officer_name 
                         FROM customers c 
                         LEFT JOIN users u ON c.assigned_officer_id = u.user_id");
} else {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE assigned_officer_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}
$customers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>Customer Management</h1>
            <a href="add_customer.php" class="button">Add New Customer</a>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <?php if ($_SESSION['role'] == 'administrator'): ?>
                            <th>Assigned Officer</th>
                        <?php endif; ?>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?php echo $customer['customer_id']; ?></td>
                            <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                            <?php if ($_SESSION['role'] == 'administrator'): ?>
                                <td><?php echo htmlspecialchars($customer['officer_name'] ?? 'Unassigned'); ?></td>
                            <?php endif; ?>
                            <td>
                                <a href="view_customer.php?id=<?php echo $customer['customer_id']; ?>" class="button small">View</a>
                                <a href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>" class="button small">Edit</a>
                                <a href="delete_customer.php?id=<?php echo $customer['customer_id']; ?>" 
                                   class="button small delete" 
                                   onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html> 