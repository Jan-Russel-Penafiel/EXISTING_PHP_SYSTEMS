<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'owner') {
    header("Location: index.php");
    exit();
}

// Fetch all products with low stock
$sql = "SELECT * FROM products WHERE quantity < 10 ORDER BY quantity ASC";
$stmt = $pdo->query($sql);
$low_stock_products = $stmt->fetchAll();

// Fetch all suppliers
$sql = "SELECT * FROM users WHERE user_type = 'supplier' ORDER BY username";
$stmt = $pdo->query($sql);
$suppliers = $stmt->fetchAll();

// Process order
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $supplier_id = $_POST['supplier_id'];
    $order_details = '';
    $total = 0;

    foreach ($_POST['order_quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $sql = "SELECT * FROM products WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;

            $order_details .= "{$product['name']} x {$quantity}: " . format_currency($subtotal) . "\n";
        }
    }

    if ($total > 0) {
        // Save order to database
        $sql = "INSERT INTO supplier_orders (supplier_id, order_details, total, status) VALUES (?, ?, ?, 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$supplier_id, $order_details, $total]);

        $success_message = "Order placed successfully with the supplier.";
    } else {
        $error_message = "Please select at least one product to order.";
    }
}
?>

<div class="container mt-4">
    <h2>Supplier Orders</h2>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <form action="suppliers.php" method="post">
        <div class="mb-3">
            <label for="supplier_id" class="form-label">Select Supplier</label>
            <select class="form-select" id="supplier_id" name="supplier_id" required>
                <?php foreach ($suppliers as $supplier): ?>
                    <option value="<?php echo $supplier['id']; ?>"><?php echo htmlspecialchars($supplier['username']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <h3>Low Stock Products</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Current Quantity</th>
                    <th>Order Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($low_stock_products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                    <td>
                        <input type="number" name="order_quantity[<?php echo $product['id']; ?>]" min="0" value="0" class="form-control">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" name="place_order" class="btn btn-primary">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>

