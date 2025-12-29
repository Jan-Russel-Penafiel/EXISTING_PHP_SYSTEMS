<?php
// Start session
session_start();

// Database connection
$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items from the database
$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

$menu_items = [];
if ($result->num_rows > 0) {
    // Fetch data into the array
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $row['quantity'],
            'info' => $row['info'] // Assuming there's an info column with the dish description
        ];
    }
}

// Process the order when the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quantity'])) {
    $order_items = $_POST['quantity']; // Get the ordered quantities
    $order_details = [];
    $total_amount = 0;

    foreach ($order_items as $item_id => $quantity) {
        if ($quantity > 0) {
            // Find the menu item based on the item_id
            foreach ($menu_items as $item) {
                if ($item['id'] == $item_id) {
                    // Check if the requested quantity is available
                    if ($quantity <= $item['quantity']) {
                        $total_price = $item['price'] * $quantity;
                        $order_details[] = [
                            'name' => $item['name'],
                            'quantity' => $quantity,
                            'price' => number_format($total_price, 2)
                        ];
                        $total_amount += $total_price;

                        // Update the available quantity in the menu
                        $new_quantity = $item['quantity'] - $quantity;
                        $update_sql = "UPDATE menu SET quantity = ? WHERE id = ?";
                        $stmt = $conn->prepare($update_sql);
                        $stmt->bind_param("ii", $new_quantity, $item['id']);
                        $stmt->execute();
                        $stmt->close();
                    } else {
                        echo "Insufficient quantity for item: " . htmlspecialchars($item['name']);
                        exit;
                    }
                }
            }
        }
    }

    // Redirect or process the order
    echo "Order placed successfully! Total amount: Php " . number_format($total_amount, 2);
    exit;
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)),
                        url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.5rem;
            position: relative;
        }

        h1::after {
            content: "🍽️";
            display: block;
            font-size: 1.5rem;
            margin-top: 0.5rem;
        }

        .menu-item {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            background: white;
            border-radius: 15px;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(139, 69, 19, 0.15);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
            font-size: 1.3rem;
        }

        .card-subtitle {
            color: #D4AF37 !important;
            font-weight: 600;
        }

        .quantity-badge {
            background: #8B4513;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.5rem;
        }

        .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .btn-info-toggle {
            color: #8B4513;
            background: none;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-info-toggle:hover {
            color: #D4AF37;
        }

        .more-info {
            background: #fff8e7 !important;
            border-left: 3px solid #D4AF37;
        }

        .btn-order {
            background: linear-gradient(45deg, #8B4513, #D4AF37);
            border: none;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            border-radius: 50px;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
        }

        .btn-order:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(139, 69, 19, 0.3);
            letter-spacing: 1px;
        }

        .category-title {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
            margin: 2rem 0 1rem;
            text-align: center;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h1>Elegant Catering Menu</h1>

    <form action="order.php" method="POST">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($menu_items as $item): ?>
                <div class="col">
                    <div class="card menu-item h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['name']); ?></h5>
                            <h6 class="card-subtitle mb-3">Php <?= number_format($item['price'], 2); ?></h6>
                            <span class="quantity-badge mb-3 d-inline-block">
                                <i class="fas fa-utensils me-1"></i>
                                Available: <?= $item['quantity']; ?> servings
                            </span>
                            
                            <div class="mb-3 mt-3">
                                <label class="form-label">Number of Servings:</label>
                                <input type="number" 
                                       name="quantity[<?= $item['id']; ?>]" 
                                       class="form-control" 
                                       min="0" 
                                       max="<?= $item['quantity']; ?>" 
                                       value="0">
                            </div>

                            <button type="button" 
                                    class="btn-info-toggle" 
                                    onclick="toggleInfo(<?= $item['id']; ?>)">
                                <i class="fas fa-info-circle me-1"></i>
                                Details
                                <i id="icon-<?= $item['id']; ?>" class="fas fa-chevron-down ms-1"></i>
                            </button>
                            
                            <div id="info-<?= $item['id']; ?>" class="more-info mt-3 p-3 rounded">
                                <p class="mb-0"><?= htmlspecialchars($item['info']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <button type="submit" class="btn-order">
                <i class="fas fa-clipboard-check me-2"></i>
                Place Your Order
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleInfo(itemId) {
        const infoElement = document.getElementById('info-' + itemId);
        const iconElement = document.getElementById('icon-' + itemId);
        
        if (infoElement.style.display === 'none' || infoElement.style.display === '') {
            infoElement.style.display = 'block';
            iconElement.classList.replace('fa-chevron-down', 'fa-chevron-up');
        } else {
            infoElement.style.display = 'none';
            iconElement.classList.replace('fa-chevron-up', 'fa-chevron-down');
        }
    }
</script>

</body>
</html>
