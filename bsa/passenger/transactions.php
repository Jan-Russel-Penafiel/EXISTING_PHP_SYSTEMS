<?php
session_start();
require_once '../config/database.php';



try {
    $stmt = $conn->prepare("SELECT t.*, tr.amount, tr.transaction_date, b.bus_number 
        FROM transactions tr 
        JOIN trips t ON tr.trip_id = t.trip_id 
        JOIN buses b ON t.bus_id = b.bus_id 
        WHERE tr.passenger_id = ? 
        ORDER BY tr.transaction_date DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $transactions = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching transactions: " . $e->getMessage();
    $transactions = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Transactions - Bus Tracking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'passenger_sidebar.php'; ?>
        
        <main class="content">
            <header class="dashboard-header">
                <h2>My Transactions</h2>
                <div class="date"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="transactions-container">
                <?php if(!empty($transactions)): ?>
                    <?php foreach($transactions as $transaction): ?>
                        <div class="transaction-card">
                            <div class="transaction-header">
                                <span class="date">
                                    <?php echo date('M d, Y', strtotime($transaction['transaction_date'])); ?>
                                </span>
                                <span class="amount">
                                    ₱<?php echo number_format($transaction['amount'], 2); ?>
                                </span>
                            </div>
                            <div class="transaction-details">
                                <p>Bus #<?php echo htmlspecialchars($transaction['bus_number']); ?></p>
                                <p>Departure: <?php echo date('H:i', strtotime($transaction['departure_time'])); ?></p>
                                <p>Arrival: <?php echo date('H:i', strtotime($transaction['arrival_time'])); ?></p>
                            </div>
                            <button onclick="viewReceipt(<?php echo $transaction['transaction_id']; ?>)">
                                View Receipt
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-transactions">No transactions found.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function viewReceipt(transactionId) {
            window.open(`view_receipt.php?id=${transactionId}`, '_blank');
        }
    </script>
</body>
</html> 