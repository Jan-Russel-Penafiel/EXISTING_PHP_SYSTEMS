<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'supplier') {
    header("Location: index.php");
    exit();
}

// Process order status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $sql = "UPDATE supplier_orders SET status = ? WHERE id = ? AND supplier_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$new_status, $order_id, $_SESSION['user_id']]);
    
    $success_message = "Order status updated successfully.";
}

// Fetch all orders for this supplier
$sql = "SELECT * FROM supplier_orders WHERE supplier_id = ? ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Supplier Orders</h2>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo format_currency($order['total']); ?></td>
                <td><?php echo ucfirst($order['status']); ?></td>
                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                <td>
                    <form action="supplier_orders.php" method="post" class="d-inline">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="new_status" class="form-select form-select-sm d-inline-block w-auto">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

