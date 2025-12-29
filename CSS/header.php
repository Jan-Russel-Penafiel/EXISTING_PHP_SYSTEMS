<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_type = $_SESSION['user_type'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sari-Sari Store Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="css/sari-sari-theme.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
      <a class="navbar-brand" href="index.php">
    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" 
         alt="Sari-Sari Store Logo" 
         height="40" 
         class="me-2">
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

