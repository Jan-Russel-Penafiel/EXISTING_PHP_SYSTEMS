<?php
require_once '../config.php';

// Check if user is logged in and is a tenant
if (!isLoggedIn() || !isTenant()) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Get tenant information including balance
$query = "SELECT t.*, u.username, u.email, un.unit_number, un.monthly_rent, p.property_name,
          COALESCE(t.balance, un.monthly_rent) as current_balance
          FROM tenants t
          JOIN users u ON t.user_id = u.user_id
          JOIN units un ON t.unit_id = un.unit_id
          JOIN properties p ON un.property_id = p.property_id
          WHERE t.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$tenant_info = mysqli_fetch_assoc($result);

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_payment'])) {
    $amount = (float)$_POST['amount'];
    $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type']);
    $payment_date = date('Y-m-d');
    $tenant_id = $tenant_info['tenant_id'];

    // For rent payments, check if amount exceeds current balance
    if ($payment_type === 'rent' && $amount > $tenant_info['current_balance']) {
        $error_message = "Payment amount cannot exceed current balance of ₱" . number_format($tenant_info['current_balance'], 2);
    } else {
        $query = "INSERT INTO payments (tenant_id, amount, payment_date, payment_type, payment_status) 
                  VALUES ('$tenant_id', '$amount', '$payment_date', '$payment_type', 'pending')";
        
        if (mysqli_query($conn, $query)) {
            // Send notification to landlord
            $landlord_query = "SELECT p.landlord_id FROM properties p 
                              JOIN units u ON p.property_id = u.property_id 
                              WHERE u.unit_id = '{$tenant_info['unit_id']}'";
            $landlord_result = mysqli_query($conn, $landlord_query);
            $landlord = mysqli_fetch_assoc($landlord_result);
            
            if ($landlord) {
                $notification_message = "New payment of ₱" . number_format($amount, 2) . " received from Unit {$tenant_info['unit_number']}";
                sendNotification($landlord['landlord_id'], $notification_message);
            }
            
            $success_message = "Payment submitted successfully! Status: Pending";
        } else {
            $error_message = "Error submitting payment: " . mysqli_error($conn);
        }
    }
}

// Get payment history
$query = "SELECT *, DATE_FORMAT(payment_date, '%Y-%m-%d') as formatted_date 
          FROM payments 
          WHERE tenant_id = '" . ($tenant_info['tenant_id'] ?? '') . "'
          ORDER BY payment_date DESC";
$payments = mysqli_query($conn, $query);

// Calculate total paid and pending amounts
$total_paid = 0;
$total_pending = 0;
$payment_history = [];
while ($payment = mysqli_fetch_assoc($payments)) {
    $payment_history[] = $payment;
    if (isset($payment) && is_array($payment)) {
        if ($payment['payment_status'] === 'confirmed') {
            $total_paid += $payment['amount'];
        } elseif ($payment['payment_status'] === 'pending') {
            $total_pending += $payment['amount'];
        }
    } else {
        // Handle the case where $payment is null or not an array
        // Optionally, log an error or display a message
    }
}

// Get next payment due date
$today = new DateTime();
$next_payment_date = new DateTime(date('Y-m-01'));
if ($today->format('d') > 1) {
    $next_payment_date->modify('+1 month');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - Tenantrix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
        }
        .nav-link {
            color: #ffffff;
        }
        .nav-link:hover {
            background: #34495e;
            color: #ffffff;
        }
        .nav-link.active {
            background: #34495e;
        }
        .payment-summary {
            transition: transform 0.2s;
        }
        .payment-summary:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="d-flex flex-column p-3">
                    <h4 class="text-white mb-4">Tenantrix</h4>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="maintenance-requests.php" class="nav-link">
                                <i class="bi bi-tools me-2"></i> Maintenance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="payments.php" class="nav-link active">
                                <i class="bi bi-credit-card me-2"></i> Payments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="lease.php" class="nav-link">
                                <i class="bi bi-file-text me-2"></i> Lease
                            </a>
                        </li>
                    </ul>
                    <hr class="text-white">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2>Payments</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newPaymentModal">
                        <i class="bi bi-plus-circle me-2"></i>Make Payment
                    </button>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Payment Summary -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card payment-summary bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Monthly Rent</h5>
                                <?php 
                                // Check if $tenant_info is set and is an array before accessing its elements
                                if (isset($tenant_info) && is_array($tenant_info)) {
                                    $monthly_rent = isset($tenant_info['monthly_rent']) ? number_format($tenant_info['monthly_rent'], 2) : '0.00';
                                } else {
                                    // Handle the case where $tenant_info is null or not an array
                                    $monthly_rent = '0.00';
                                    // Optionally, log an error or display a message
                                }
                                ?>
                                <h2 class="card-text">₱<?php echo $monthly_rent; ?></h2>
                                <p class="mb-0">Due on the 1st of each month</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card payment-summary bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Current Balance</h5>
                                <?php 
                                // Check if $tenant_info is set and is an array before accessing its elements
                                if (isset($tenant_info) && is_array($tenant_info)) {
                                    $current_balance = number_format($tenant_info['current_balance'], 2);
                                } else {
                                    // Handle the case where $tenant_info is null or not an array
                                    $current_balance = '0.00';
                                    // Optionally, log an error or display a message
                                }
                                ?>
                                <h2 class="card-text">₱<?php echo $current_balance; ?></h2>
                                <p class="mb-0">Next due: <?php echo $next_payment_date->format('M j, Y'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card payment-summary bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Paid</h5>
                                <h2 class="card-text">₱<?php echo number_format($total_paid, 2); ?></h2>
                                <p class="mb-0">All confirmed payments</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card payment-summary bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Pending Payments</h5>
                                <h2 class="card-text">₱<?php echo number_format($total_pending, 2); ?></h2>
                                <p class="mb-0">Awaiting confirmation</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment History -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment History</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payment_history as $payment): ?>
                                        <tr>
                                            <td><?php echo $payment['formatted_date']; ?></td>
                                            <td><?php echo ucfirst($payment['payment_type']); ?></td>
                                            <td>₱<?php echo number_format($payment['amount'], 2); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $payment['payment_status'] == 'confirmed' ? 'success' : 
                                                        ($payment['payment_status'] == 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo ucfirst($payment['payment_status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Payment Modal -->
    <div class="modal fade" id="newPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Make Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Payment Type</label>
                            <select class="form-select" name="payment_type" required>
                                <option value="rent">Rent Payment</option>
                                <option value="deposit">Security Deposit</option>
                                <option value="maintenance">Maintenance Fee</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <?php 
                                // Check if $tenant_info is set and is an array before accessing its elements
                                if (isset($tenant_info) && is_array($tenant_info)) {
                                    $current_balance = $tenant_info['current_balance'];
                                } else {
                                    // Handle the case where $tenant_info is null or not an array
                                    $current_balance = '0.00';
                                    // Optionally, log an error or display a message
                                }
                                ?>
                                <input type="number" class="form-control" name="amount" step="0.01" min="0" 
                                       max="<?php echo $current_balance; ?>" required>
                            </div>
                            <small class="text-muted">Maximum payment amount: ₱<?php echo number_format($current_balance, 2); ?></small>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Payment will be marked as pending until confirmed by the landlord.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="submit_payment" class="btn btn-primary">Submit Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>