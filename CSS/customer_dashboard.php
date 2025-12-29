<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'customer') {
    header("Location: index.php");
    exit();
}

// Fetch customer's order history
$sql = "SELECT * FROM sales WHERE customer_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$recent_orders = $stmt->fetchAll();

// Fetch customer's product requests
$sql = "SELECT * FROM customer_needs WHERE customer_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$product_requests = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Customer Dashboard</h2>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Recent Orders</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_orders)): ?>
                        <p>No recent orders.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($recent_orders as $order): ?>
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
                    <h3>Product Requests</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($product_requests)): ?>
                        <p>No product requests.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($product_requests as $request): ?>
                                <li class="list-group-item">
                                    <?php echo htmlspecialchars($request['product_name']); ?> - 
                                    <?php echo ucfirst($request['status']); ?> - 
                                    <?php echo date('M j, Y', strtotime($request['created_at'])); ?>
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
                    <a href="customer_order.php" class="btn btn-primary me-2">Place New Order</a>
                    <a href="customer_needs.php" class="btn btn-secondary">Request a Product</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

