<?php 
include 'header.php';

if ($_SESSION['user_type'] != 'owner') {
    header("Location: index.php");
    exit();
}

// Fetch all products
$sql = "SELECT * FROM products WHERE quantity > 0 ORDER BY name";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();

// Process sale
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['process_sale'])) {
    $total = 0;
    $receipt = "Receipt:\n\n";
    $sale_items = [];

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

                $receipt .= "{$product['name']} x {$quantity}: " . format_currency($subtotal) . "\n";

                // Update inventory
                $new_quantity = $product['quantity'] - $quantity;
                $sql = "UPDATE products SET quantity = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$new_quantity, $product_id]);

                $sale_items[] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];
            }
        }
    }

    $receipt .= "\nTotal: " . format_currency($total);

    // Save sale to database
    $sql = "INSERT INTO sales (total, receipt) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$total, $receipt]);
    $sale_id = $pdo->lastInsertId();

    // Save sale items
    $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    foreach ($sale_items as $item) {
        $stmt->execute([$sale_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    $success_message = "Sale processed successfully.";
}
?>

<div class="container mt-4">
    <h2>Process Sale</h2>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <form action="sales.php" method="post">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Available Quantity</th>
                    <th>Quantity to Sell</th>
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
        <button type="submit" name="process_sale" class="btn btn-primary">Process Sale</button>
    </form>

    <?php if (isset($receipt)): ?>
    <h3 class="mt-4">Receipt</h3>
    <pre><?php echo $receipt; ?></pre>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

