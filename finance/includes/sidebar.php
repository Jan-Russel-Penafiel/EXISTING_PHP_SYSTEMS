<?php
// Ensure this file is not accessed directly
if (!defined('BASEPATH')) {
    define('BASEPATH', true);
}



// Get the current page name for highlighting active menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div class="logo">
        <h2>Loan Management System</h2>
    </div>
    
    <nav class="nav-menu">
        <ul>
            <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php">Dashboard</a>
            </li>
            
            <li class="<?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
                <a href="customers.php">Customers</a>
            </li>
            
            <li class="<?php echo $current_page == 'loan_application.php' ? 'active' : ''; ?>">
                <a href="loan_application.php">Loans</a>
            </li>
        
            <li class="<?php echo $current_page == 'payments.php' ? 'active' : ''; ?>">
                <a href="payments.php">Payments</a>
            </li>
         
            
            <?php if ($_SESSION['role'] == 'administrator'): ?>
            <li class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <a href="users.php">Users</a>
            </li>
            
            <li class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <a href="reports.php">Reports</a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <div class="user-info">
        <?php if (isset($_SESSION['username'])): ?>
            <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <?php else: ?>
            <span class="username">Guest</span>
        <?php endif; ?>
        <p class="role"><?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?></p>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div> 