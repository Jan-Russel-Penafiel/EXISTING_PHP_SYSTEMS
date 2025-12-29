<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'supplier') {
    header("Location: index.php");
    exit();
}

// Fetch supplier's pending orders
$sql = "SELECT * FROM supplier_orders WHERE supplier_id = ? AND status = 'pending' ORDER BY created_at DESC LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$pending_orders = $stmt->fetchAll();

// Fetch supplier's recent completed orders
$sql = "SELECT * FROM supplier_orders WHERE supplier_id = ? AND status = 'completed' ORDER BY created_at DESC LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$completed_orders = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Supplier Dashboard</h2>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Pending Orders</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($pending_orders)): ?>
                        <p>No pending orders.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($pending_orders as $order): ?>
                                <li class="list-group-item">
                                    Order #<?php echo $order['id']; ?> - 
                                    <?php echo format_currency($order['total']); ?> - 
                                    <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Recent Completed Orders</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($completed_orders)): ?>
                        <p>No completed orders.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($completed_orders as $order): ?>
                                <li class="list-group-item">
                                    Order #<?php echo $order['id']; ?> - 
                                    <?php echo format_currency($order['total']); ?> - 
                                    <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <a href="supplier_orders.php" class="btn btn-primary">View All Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

