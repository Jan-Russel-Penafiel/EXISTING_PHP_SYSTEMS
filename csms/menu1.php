<?php
session_start();


$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$menu_items = [];
$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $row['quantity']
        ];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Catering Menu Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(
                rgba(0, 0, 0, 0.85), 
                rgba(139, 69, 19, 0.95)
            ),
            url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            animation: gradientMove 15s ease infinite;
        }

        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.1);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        h1::after {
            content: "🍽️";
            display: block;
            font-size: 1.5rem;
            margin-top: 0.5rem;
        }

        .menu-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1) !important;
            padding: 1.5rem !important;
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 1rem;
            background: linear-gradient(
                45deg, 
                rgba(255, 255, 255, 0.95), 
                rgba(255, 255, 255, 0.85)
            );
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(45deg, #8B4513, #D4AF37);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .menu-item:hover::before {
            opacity: 1;
        }

        .menu-item:hover {
            background: rgba(139, 69, 19, 0.05);
            transform: translateX(5px);
        }

        .fw-medium {
            color: #8B4513;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
        }

        .text-warning {
            color: #D4AF37 !important;
        }

        .text-success {
            color: #8B4513 !important;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            border: 2px solid rgba(139, 69, 19, 0.1);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            transform: translateY(-2px);
            border-color: #D4AF37;
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
        }

        .btn-success {
            background: linear-gradient(45deg, #8B4513, #D4AF37);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(139, 69, 19, 0.3);
            background: linear-gradient(45deg, #D4AF37, #8B4513);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
            font-size: 1.5rem;
            text-align: center;
        }

        .bg-light {
            background: rgba(255, 255, 255, 0.9) !important;
        }

        /* New decorative elements */
        .menu-item i {
            color: #D4AF37;
            margin-right: 0.5rem;
        }

        .quantity-badge {
            background: linear-gradient(45deg, #8B4513, #D4AF37);
            padding: 0.4rem 1rem;
            border-radius: 25px;
            box-shadow: 0 3px 10px rgba(139, 69, 19, 0.2);
            transition: all 0.3s ease;
        }

        .quantity-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
        }

        /* Animated elements */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }

        /* Enhanced Background Animation */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Decorative Corner Elements */
        .card::before,
        .card::after {
            content: '🍽️';
            position: absolute;
            font-size: 1.5rem;
            opacity: 0.2;
        }

        .card::before {
            top: 10px;
            left: 10px;
        }

        .card::after {
            bottom: 10px;
            right: 10px;
            transform: rotate(180deg);
        }

        /* New Category Labels */
        .category-label {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: linear-gradient(45deg, #8B4513, #D4AF37);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(139, 69, 19, 0.2);
        }

        /* New Price Tag Design */
        .price-tag {
            position: relative;
            display: inline-block;
            padding: 0.4rem 1.2rem;
            background: #D4AF37;
            color: white;
            border-radius: 4px;
            transform: skew(-10deg);
        }

        .price-tag::before {
            content: '';
            position: absolute;
            top: 0;
            left: -6px;
            width: 12px;
            height: 100%;
            background: #8B4513;
            transform: skew(20deg);
        }

        /* Enhanced Add New Dish Section */
        .add-dish-section {
            position: relative;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(
                45deg,
                rgba(139, 69, 19, 0.05),
                rgba(212, 175, 55, 0.05)
            );
        }

        .add-dish-section::before {
            content: '👨‍🍳';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2rem;
            filter: drop-shadow(0 3px 5px rgba(0,0,0,0.2));
        }

        /* Loading Animation */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .loading {
            background: linear-gradient(
                90deg,
                rgba(255,255,255,0) 0%,
                rgba(255,255,255,0.5) 50%,
                rgba(255,255,255,0) 100%
            );
            background-size: 1000px 100%;
            animation: shimmer 2s infinite linear;
        }

        /* Status Indicators */
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }

        .status-active {
            background: #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);
        }

        .status-low {
            background: #FFC107;
            box-shadow: 0 0 10px rgba(255, 193, 7, 0.5);
        }

        .status-out {
            background: #F44336;
            box-shadow: 0 0 10px rgba(244, 67, 54, 0.5);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1>Catering Menu Management</h1>

            <?php if (isset($_SESSION['errors'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= implode('<br>', $_SESSION['errors']); ?>
                    <?php unset($_SESSION['errors']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $_SESSION['success']; ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form action="update_menu.php" method="POST">
                <?php foreach ($menu_items as $item): ?>
                    <div class="menu-item">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <i class="fas fa-utensils floating-icon"></i>
                                <span class="fw-medium"><?= htmlspecialchars($item['name']); ?></span>
                            </div>
                            <div class="col-md-3">
                                <span class="quantity-badge">
                                    <i class="fas fa-layer-group"></i>
                                    Stock: <?= $item['quantity']; ?>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <i class="fas fa-tags"></i>
                                <span class="text-success">Php <?= number_format($item['price'], 2); ?></span>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="number" name="quantity[<?= $item['id']; ?>]" 
                                           class="form-control" min="0" 
                                           value="<?= $item['quantity']; ?>" required
                                           placeholder="Quantity">
                                    <input type="number" name="price[<?= $item['id']; ?>]" 
                                           class="form-control" min="0" step="0.01" 
                                           value="<?= $item['price']; ?>" required
                                           placeholder="Price">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-success d-block mx-auto mt-4">
                    <i class="fas fa-save me-2"></i>Update Menu
                </button>
            </form>

            <div class="card mt-5">
                <div class="card-body">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle me-2"></i>Add New Dish
                    </h3>
                    <form action="add_dish.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="🍽️ Dish Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="number" name="price" class="form-control" placeholder="💰 Price" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <input type="number" name="quantity" class="form-control" placeholder="📦 Quantity" min="0" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Add New Dish
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
