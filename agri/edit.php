<?php
require 'config.php';
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $sql = "UPDATE products SET name = ?, category = ?, price = ?, quantity = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdiss", $name, $category, $price, $quantity, $description, $id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Farm Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --farm-green: #81b29a;
            --farm-brown: #8B4513;
            --farm-beige: #f4f1de;
            --farm-dark: #3d405b;
            --farm-accent: #e07a5f;
        }
        
        body {
            background: var(--farm-beige) url('data:image/svg+xml,%3Csvg width="52" height="26" viewBox="0 0 52 26" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%2381b29a" fill-opacity="0.1"%3E%3Cpath d="M10 10c0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6h2c0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4v2c-3.314 0-6-2.686-6-6 0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6zm25.464-1.95l8.486 8.486-1.414 1.414-8.486-8.486 1.414-1.414z" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
            color: var(--farm-dark);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .product-form {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            position: relative;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .form-header {
            background: var(--farm-green);
            background: linear-gradient(135deg, var(--farm-green) 0%, #5a8f77 100%);
            color: white;
            padding: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,%3Csvg width="70" height="70" viewBox="0 0 70 70" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%23ffffff" fill-opacity="0.1" fill-rule="evenodd"%3E%3Cpath d="M0 0h35v35H0V0zm5 5h25v25H5V5zm5 5h15v15H10V10z"/%3E%3C/g%3E%3C/svg%3E');
            opacity: 0.3;
        }

        .form-header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .form-header p {
            opacity: 0.9;
            margin-bottom: 0;
            font-size: 1.1rem;
        }

        .form-content {
            padding: 2.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            padding: 0.8rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--farm-green);
            box-shadow: 0 0 0 0.2rem rgba(129, 178, 154, 0.25);
            background-color: white;
        }

        .form-label {
            font-weight: 600;
            color: var(--farm-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .btn-farm {
            background-color: var(--farm-green);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-farm:hover {
            background-color: var(--farm-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .category-icon {
            font-size: 1.2rem;
            margin-right: 0.5rem;
            color: var(--farm-green);
            width: 24px;
            text-align: center;
        }

        .input-group-text {
            background-color: var(--farm-beige);
            border: 2px solid #e9ecef;
            border-right: none;
        }

        .category-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .category-option i {
            color: var(--farm-green);
        }

        .form-floating {
            margin-bottom: 1rem;
        }

        .btn-group-lg > .btn {
            padding: 12px 30px;
        }

        /* Animated background for header */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-header {
            background-size: 200% 200%;
            animation: gradientBG 15s ease infinite;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="product-form">
                    <div class="form-header">
                        <h1><i class="fas fa-tractor me-2"></i>Edit Farm Product</h1>
                        <p>Update your agricultural product details</p>
                    </div>
                    
                    <div class="form-content">
                        <form method="POST" class="needs-validation" novalidate>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-seedling category-icon"></i>Product Name
                                </label>
                                <input type="text" class="form-control form-control-lg" name="name" 
                                       value="<?= htmlspecialchars($product['name']) ?>" required>
                                <div class="invalid-feedback">Please provide a product name.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-seedling category-icon"></i>Category
                                </label>
                                <select class="form-select form-select-lg" name="category" required>
                                    <option value="" disabled selected>Select category</option>
                                    <option value="Fruits">Fruits</option>
                                    <option value="Vegetables">Vegetables</option>
                                    <option value="Grains">Grains</option>
                                    <option value="Dairy">Dairy</option>
                                    <option value="Meat">Meat</option>
                                    <option value="Seeds">Seeds</option>
                                    <option value="Fertilizers">Fertilizers</option>
                                    <option value="Pesticides">Pesticides</option>
                                    <option value="Machinery">Machinery</option>
                                    <option value="Equipment">Equipment</option>
                                    <option value="Supplies">Supplies</option>
                                    <option value="Services">Services</option>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-dollar-sign category-icon"></i>Price
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" class="form-control form-control-lg" name="price" 
                                           value="<?= htmlspecialchars($product['price']) ?>" required>
                                    <div class="invalid-feedback">Please provide a price.</div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-balance-scale category-icon"></i>Quantity
                                </label>
                                <input type="number" class="form-control form-control-lg" name="quantity" 
                                       value="<?= htmlspecialchars($product['quantity']) ?>" required>
                                <div class="invalid-feedback">Please provide a quantity.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-file-alt category-icon"></i>Description
                                </label>
                                <textarea class="form-control form-control-lg" name="description" rows="3" 
                                          required><?= htmlspecialchars($product['description']) ?></textarea>
                                <div class="invalid-feedback">Please provide a description.</div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" class="btn btn-farm btn-lg">
                                    <i class="fas fa-save me-2"></i>Update Product
                                </button>
                                <a href="index.php" class="btn btn-secondary btn-lg ms-3">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Your existing validation script -->
</body>
</html>
