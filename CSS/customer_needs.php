<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_type = $_SESSION['user_type'];

// Add new customer need
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_need'])) {
  $product_name = sanitize_input($_POST['product_name']);
  $description = sanitize_input($_POST['description']);
  $customer_id = $_SESSION['user_id'];

  $sql = "INSERT INTO customer_needs (customer_id, product_name, description) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$customer_id, $product_name, $description]);
}

// Fetch all customer needs
$sql = "SELECT cn.*, u.username FROM customer_needs cn JOIN users u ON cn.customer_id = u.id ORDER BY cn.created_at DESC";
$stmt = $pdo->query($sql);
$needs = $stmt->fetchAll();

// Update need status (for store owners)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status']) && $user_type == 'owner') {
  $need_id = $_POST['need_id'];
  $status = $_POST['status'];

  $sql = "UPDATE customer_needs SET status = ? WHERE id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$status, $need_id]);

  header("Location: customer_needs.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Needs - Sari-Sari Store Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="css/sari-sari-theme.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
          <a class="navbar-brand" href="index.php">
              <img src="images/sari-sari-logo.svg" alt="Sari-Sari Store" height="40" class="me-2">
              Sari-Sari Store
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ms-auto">
                  <?php if ($user_type == 'owner'): ?>
                  <li class="nav-item">
                      <a class="nav-link" href="inventory.php">Inventory</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="sales.php">Sales</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="suppliers.php">Suppliers</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="reports.php">Reports</a>
                  </li>
                  <?php elseif ($user_type == 'customer'): ?>
                  <li class="nav-item">
                      <a class="nav-link" href="customer_dashboard.php">Dashboard</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="customer_order.php">Place Order</a>
                  </li>
                  <?php elseif ($user_type == 'supplier'): ?>
                  <li class="nav-item">
                      <a class="nav-link" href="supplier_dashboard.php">Dashboard</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="supplier_orders.php">View Orders</a>
                  </li>
                  <?php endif; ?>
                  <li class="nav-item">
                      <a class="nav-link" href="customer_needs.php">Customer Needs</a>
                  </li>
               
                  <li class="nav-item">
                      <a class="nav-link" href="logout.php">Logout</a>
                  </li>
              </ul>
          </div>
      </div>
  </nav>

  <div class="container mt-4">
      <h2>Customer Needs</h2>
      
      <?php if ($user_type == 'customer'): ?>
      <form action="customer_needs.php" method="post" class="mb-4">
          <h3>Add New Need</h3>
          <div class="mb-3">
              <label for="product_name" class="form-label">Product Name</label>
              <input type="text" class="form-control" id="product_name" name="product_name" required>
          </div>
          <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="3"></textarea>
          </div>
          <button type="submit" name="add_need" class="btn btn-primary">Add Need</button>
      </form>
      <?php endif; ?>

      <h3>Current Needs</h3>
      <table class="table">
          <thead>
              <tr>
                  <th>Customer</th>
                  <th>Product Name</th>
                  <th>Description</th>
                  <th>Status</th>
                  <?php if ($user_type == 'owner'): ?>
                  <th>Action</th>
                  <?php endif; ?>
              </tr>
          </thead>
          <tbody>
              <?php foreach ($needs as $need): ?>
              <tr>
                  <td><?php echo htmlspecialchars($need['username']); ?></td>
                  <td><?php echo htmlspecialchars($need['product_name']); ?></td>
                  <td><?php echo htmlspecialchars($need['description']); ?></td>
                  <td><?php echo htmlspecialchars($need['status']); ?></td>
                  <?php if ($user_type == 'owner'): ?>
                  <td>
                      <form action="customer_needs.php" method="post" class="d-inline">
                          <input type="hidden" name="need_id" value="<?php echo $need['id']; ?>">
                          <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                              <option value="pending" <?php echo $need['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                              <option value="fulfilled" <?php echo $need['status'] == 'fulfilled' ? 'selected' : ''; ?>>Fulfilled</option>
                          </select>
                          <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                      </form>
                  </td>
                  <?php endif; ?>
              </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>

