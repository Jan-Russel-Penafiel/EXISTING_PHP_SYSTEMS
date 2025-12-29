<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'customer') {
    header("Location: index.php");
    exit();
}

// Fetch all available products
$sql = "SELECT * FROM products WHERE quantity > 0 ORDER BY name";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();

// Process order
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $total = 0;
    $order_items = [];

    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $sql = "SELECT * FROM products WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            if ($quantity <= $product['quantity']) {
                $subtotal = $product['price'] * $quantity;
                $total += $subtotal;

                $order_items[] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];
            }
        }
    }

    if (!empty($order_items)) {
        // Save order to database
        $sql = "INSERT INTO sales (customer_id, total) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();

        // Save order items
        $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        foreach ($order_items as $item) {
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
            
            // Update product quantity
            $sql = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
            $stmt2 = $pdo->prepare($sql);
            $stmt2->execute([$item['quantity'], $item['product_id']]);
        }

        $success_message = "Order placed successfully. Your order ID is #" . $order_id;
    } else {
        $error_message = "Please select at least one product to order.";
    }
}
?>

<div class="container mt-4">
    <h2>Place an Order</h2>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <form action="customer_order.php" method="post">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Available Quantity</th>
                    <th>Order Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo format_currency($product['price']); ?></td>
                    <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                    <td>
                        <input type="number" name="quantity[<?php echo $product['id']; ?>]" min="0" max="<?php echo $product['quantity']; ?>" value="0" class="form-control">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" name="place_order" class="btn btn-primary">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>

