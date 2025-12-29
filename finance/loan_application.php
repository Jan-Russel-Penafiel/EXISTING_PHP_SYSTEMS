<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch customers for dropdown
$stmt = $conn->prepare("SELECT customer_id, full_name FROM customers");
$stmt->execute();
$customers = $stmt->fetchAll();

// Add query to fetch loan records with payment information
$loans_stmt = $conn->prepare("
    SELECT 
        l.*,
        c.full_name,
        COALESCE((SELECT SUM(amount) FROM payments WHERE loan_id = l.loan_id), 0) as paid_amount,
        CASE 
            WHEN l.status = 'pending' THEN 'Pending Approval'
            WHEN l.status = 'approved' THEN 'Approved'
            WHEN l.status = 'disbursed' THEN 'Active'
            WHEN l.status = 'completed' THEN 'Completed'
            WHEN l.status = 'rejected' THEN 'Rejected'
            ELSE 'Unknown'
        END as status_label
    FROM loans l 
    JOIN customers c ON l.customer_id = c.customer_id 
    ORDER BY l.created_at DESC
");
$loans_stmt->execute();
$loans = $loans_stmt->fetchAll();

// Add input validation and sanitization
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    
    // Validate customer_id
    $customer_id = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);
    if (!$customer_id) {
        $errors[] = "Invalid customer selection";
    }
    
    // Validate amount
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
    if (!$amount || $amount <= 0) {
        $errors[] = "Invalid loan amount";
    }
    
    // Sanitize purpose
    $purpose = trim(filter_input(INPUT_POST, 'purpose', FILTER_SANITIZE_STRING));
    if (empty($purpose)) {
        $errors[] = "Purpose is required";
    }
    
    // Validate interest rate
    $interest_rate = filter_input(INPUT_POST, 'interest_rate', FILTER_VALIDATE_FLOAT);
    if (!$interest_rate || $interest_rate < 0 || $interest_rate > 100) {
        $errors[] = "Invalid interest rate";
    }
    
    // Validate term months
    $term_months = filter_input(INPUT_POST, 'term_months', FILTER_VALIDATE_INT);
    if (!$term_months || $term_months <= 0) {
        $errors[] = "Invalid loan term";
    }
    
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO loans (customer_id, amount, purpose, interest_rate, term_months, created_at) 
                                  VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$customer_id, $amount, $purpose, $interest_rate, $term_months]);
            
            $success = "Loan application submitted successfully!";
            
            // Redirect to prevent form resubmission
            header("Location: loan_application.php?success=1");
            exit();
        } catch(PDOException $e) {
            $error = "Error submitting loan application: " . htmlspecialchars($e->getMessage());
        }
    }
}

// Move success message handling after redirect
if (isset($_GET['success'])) {
    $success = "Loan application submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Loan Application - Microfinance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="content">
            <h1>New Loan Application</h1>
            
            <?php if (isset($success)) echo "<p class='success'>" . htmlspecialchars($success) . "</p>"; ?>
            <?php if (isset($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>
            <?php if (!empty($errors)): ?>
                <div class="error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="loan-form">
                <div class="form-group">
                    <label>Select Customer:</label>
                    <select name="customer_id" required>
                        <option value="">Select a customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?php echo $customer['customer_id']; ?>">
                                <?php echo htmlspecialchars($customer['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Loan Amount:</label>
                    <input type="number" name="amount" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Purpose:</label>
                    <textarea name="purpose" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Interest Rate (%):</label>
                    <input type="number" name="interest_rate" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Term (months):</label>
                    <input type="number" name="term_months" required>
                </div>
                
                <button type="submit">Submit Application</button>
            </form>
            
            <h2>Loan Applications</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Interest Rate</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th>Date Applied</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $loan): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($loan['full_name']); ?></td>
                                <td>₱<?php echo number_format($loan['amount'], 2); ?></td>
                                <td>₱<?php echo number_format($loan['paid_amount'], 2); ?></td>
                                <td>₱<?php echo number_format($loan['amount'] - $loan['paid_amount'], 2); ?></td>
                                <td><?php echo number_format($loan['interest_rate'], 2); ?>%</td>
                                <td><?php echo htmlspecialchars($loan['term_months']); ?> months</td>
                                <td>
                                    <span class="status-badge status-<?php echo $loan['status']; ?>">
                                        <?php echo $loan['status_label']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($loan['created_at'])); ?></td>
                                <td>
                                    <a href="loan_details.php?id=<?php echo $loan['loan_id']; ?>" 
                                       class="button small">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html> 