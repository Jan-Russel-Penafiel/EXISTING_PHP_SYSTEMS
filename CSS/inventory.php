<?php 
include 'header.php';

// Add new product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = sanitize_input($_POST['name']);
    $price = sanitize_input($_POST['price']);
    $quantity = sanitize_input($_POST['quantity']);
    $expiration_date = sanitize_input($_POST['expiration_date']);

    if (validate_number($price) && validate_number($quantity)) {
        $sql = "INSERT INTO products (name, price, quantity, expiration_date) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $price, $quantity, $expiration_date]);
        $success_message = "Product added successfully.";
    } else {
        $error_message = "Invalid price or quantity.";
    }
}

// Fetch all products
$sql = "SELECT * FROM products ORDER BY name";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();

// Check for expired products
$today = date('Y-m-d');
$sql = "SELECT * FROM products WHERE expiration_date <= ? ORDER BY expiration_date";
$stmt = $pdo->prepare($sql);
$stmt->execute([$today]);
$expired_products = $stmt->fetchAll();

// Check for products expiring soon (within 7 days)
$week_from_now = date('Y-m-d', strtotime('+7 days'));
$sql = "SELECT * FROM products WHERE expiration_date > ? AND expiration_date <= ? ORDER BY expiration_date";
$stmt = $pdo->prepare($sql);
$stmt->execute([$today, $week_from_now]);
$expiring_soon = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Inventory Management</h2>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($expired_products)): ?>
        <div class="alert alert-danger">
            <h4>Expired Products:</h4>
            <ul>
                <?php foreach ($expired_products as $product): ?>
                    <li><?php echo htmlspecialchars($product['name']); ?> (Expired on: <?php echo $product['expiration_date']; ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($expiring_soon)): ?>
        <div class="alert alert-warning">
            <h4>Products Expiring Soon:</h4>
            <ul>
                <?php foreach ($expiring_soon as $product): ?>
                    <li><?php echo htmlspecialchars($product['name']); ?> (Expiring on: <?php echo $product['expiration_date']; ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form action="inventory.php" method="post" class="mb-4">
        <h3>Add New Product</h3>
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="mb-3">
            <label for="expiration_date" class="form-label">Expiration Date</label>
            <input type="date" class="form-control" id="expiration_date" name="expiration_date" required>
        </div>
        <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
    </form>

    <h3>Current Inventory</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo format_currency($product['price']); ?></td>
                <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                <td><?php echo htmlspecialchars($product['expiration_date']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

