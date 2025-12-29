<?php
require 'config.php';
include 'functions.php'; // Include the functions.php file
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['order_id']) && isset($_POST['quantity'])) {
    $order_id = (int)$_POST['order_id'];
    $quantity = (int)$_POST['quantity']; // Get the quantity from the form

    // Check if quantity is valid
    if ($quantity > 0) {
        $conn = connectDatabase();
        if ($conn) {
            // Get the product details including price
            $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
            $stmt->bind_param("i", $order_id);
            if ($stmt->execute()) {
                $stmt->bind_result($product_name, $price);
                if ($stmt->fetch()) {
                    // Calculate total price
                    $total_price = $price * $quantity;
                } else {
                    // Handle case where no product was found
                    $product_name = null;
                    $price = 0;
                }
            } else {
                // Handle query execution error
                echo 'Error executing query: ' . $stmt->error;
            }
            $stmt->close();

            // Deduct the quantity from the product
            $stmt = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            $stmt->bind_param("ii", $quantity, $order_id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) { 
                    $orderConfirmed = true; // Set the flag to true if the order was successful
                } else {
                    $orderConfirmed = false; // Set the flag to false if there was an issue
                }
            } else {
                // Handle query execution error
                echo 'Error executing query: ' . $stmt->error;
            }
            $stmt->close();

            // Ensure $product_name, $total_price, and $orderConfirmed are defined before capturing order details
            if (isset($product_name) && isset($total_price) && $orderConfirmed) {
                // Capture order details
                $orderDetails = [
                    'items' => $product_name . ' x ' . $quantity,
                    'total' => $total_price
                ];

                // Display the receipt
                ?>
                <div class="text-center">
                    <h2>Receipt</h2>
                    <p>Product: <?= htmlspecialchars($orderDetails['items']) ?></p>
                    <p>Total Price: ₱<?= number_format($orderDetails['total'], 2) ?></p>
                </div>
                <?php
                ?>
                <script>
                    function displayReceipt() {
                        alert('Receipt generated successfully!');
                    }
                    displayReceipt();
                </script>
                <?php
            } else {
                echo '<p>Order could not be processed. Please try again.</p>';
            }
        }
    }
}

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get sort parameters
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'new_id';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

// Validate sort column to prevent SQL injection
$allowed_columns = ['new_id', 'name', 'category', 'price', 'quantity'];
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'new_id';
}

// Modify the SQL query to include search and sorting
$sql = "SELECT * FROM (
    SELECT *, (@row_number:=@row_number+1) AS new_id 
    FROM products, (SELECT @row_number:=0) AS r";
if ($search) {
    $search = $conn->real_escape_string($search);
    $sql .= " WHERE name LIKE '%$search%' 
              OR category LIKE '%$search%' 
              OR description LIKE '%$search%'";
}
$sql .= ") AS numbered_rows ORDER BY $sort_column $sort_order";
$result = $conn->query($sql);
if (!$result) {
    echo 'Error executing query: ' . $conn->error;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agricultural Products Management</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --forest-green: #2c5530;
            --leaf-green: #4b7b3f;
            --wheat: #f5deb3;
            --earth-brown: #8b4513;
            --clay: #d4a56a;
            --cream: #fff8dc;
            --soil: #5c4033;
            --grass: #567d46;
            --sunshine: #ffd700;
            --morning-mist: rgba(255, 255, 255, 0.95);
        }

        body {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.92)),
                url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Merriweather', serif;
            color: var(--forest-green);
            position: relative;
        }

        /* Add floating nature elements */
        body::before,
        body::after {
            content: '';
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        body::before {
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23567d46" opacity="0.1"><path d="M12 2L15 12L12 22L9 12z"/></svg>') repeat;
            animation: floatingLeaves 120s linear infinite;
        }

        @keyframes floatingLeaves {
            from { transform: translateY(-100%); }
            to { transform: translateY(100%); }
        }

        .navbar {
            background: linear-gradient(135deg, var(--soil), var(--forest-green)) !important;
            border-bottom: 3px solid var(--sunshine);
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1000;
        }

        .navbar::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%,
                var(--sunshine) 20%,
                var(--sunshine) 80%,
                transparent 100%
            );
            animation: shine 3s infinite linear;
        }

        @keyframes shine {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--wheat) !important;
        }

        .navbar-brand i {
            color: var(--wheat);
            margin-right: 10px;
        }

        .nav-link {
            color: var(--wheat) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        h1 {
            font-family: 'Amatic SC', cursive;
            font-size: 4rem;
            color: var(--soil);
            text-shadow: 3px 3px 0 var(--grass),
                         -1px -1px 0 var(--wheat);
            position: relative;
            display: inline-block;
            padding: 0 50px;
            margin-bottom: 2rem;
        }

        h1::before, h1::after {
            content: '🌾';
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2.5rem;
            animation: sway 3s ease-in-out infinite;
        }

        @keyframes sway {
            0%, 100% { transform: translateY(-50%) rotate(-5deg); }
            50% { transform: translateY(-50%) rotate(5deg); }
        }

        .btn {
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 50%);
            transform: scale(0);
            transition: transform 0.5s ease-out;
        }

        .btn:hover::after {
            transform: scale(1);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--forest-green), var(--leaf-green));
            border: none;
            box-shadow: 0 4px 15px rgba(75, 123, 63, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, var(--leaf-green), var(--forest-green));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(75, 123, 63, 0.4);
        }

        .btn-warning {
            background-color: var(--clay);
            border-color: var(--clay);
            color: white;
        }

        .btn-danger {
            background-color: #a83232;
            border: none;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
            border: none;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
        }

        .table thead th {
            background: linear-gradient(135deg, var(--soil), var(--forest-green));
            color: var(--wheat);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            border: none;
            padding: 15px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.7);
        }

        .table tbody tr:hover {
            background: rgba(255,255,255,0.9);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .container {
            background: var(--morning-mist);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.15),
                        inset 0 0 20px rgba(255,255,255,0.5);
            position: relative;
            overflow: hidden;
            border: 2px solid var(--grass);
            backdrop-filter: blur(10px);
        }

        /* Decorative corners */
        .container::before,
        .container::after,
        .container > *:first-child::before,
        .container > *:first-child::after {
            content: '🌿';
            position: absolute;
            font-size: 1.5rem;
            opacity: 0.3;
            transition: all 0.3s ease;
        }

        .container::before { top: 10px; left: 10px; transform: rotate(-45deg); }
        .container::after { top: 10px; right: 10px; transform: rotate(45deg); }
        .container > *:first-child::before { bottom: 10px; left: 10px; transform: rotate(-135deg); }
        .container > *:first-child::after { bottom: 10px; right: 10px; transform: rotate(135deg); }

        .container:hover::before,
        .container:hover::after,
        .container:hover > *:first-child::before,
        .container:hover > *:first-child::after {
            opacity: 0.6;
            transform: scale(1.2) rotate(0deg);
        }

        .btn-sm {
            padding: 5px 15px;
            font-size: 0.8rem;
        }

        /* Add icon to Add Product button */
        .btn-primary i {
            margin-right: 8px;
        }

        /* Custom Loading Animation */
        .table-loading {
            position: relative;
        }

        .table-loading::before {
            content: '🌱';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2rem;
            animation: grow 1.5s ease-in-out infinite;
        }

        @keyframes grow {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            50% { transform: translate(-50%, -70%) scale(1.2); opacity: 0.7; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }

        .input-group .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .form-control:focus {
            border-color: var(--grass);
            box-shadow: 0 0 0 0.2rem rgba(75, 123, 63, 0.25);
        }

        .alert-info {
            background-color: var(--morning-mist);
            border-color: var(--grass);
            color: var(--forest-green);
        }

        /* Add these styles to your existing CSS */
        .table thead th a {
            text-decoration: none;
            color: var(--wheat) !important;
            display: block;
        }

        .table thead th a:hover {
            color: white !important;
            text-decoration: none;
        }

        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }

        .btn-group-sm .disabled {
            pointer-events: none;
            min-width: 3rem;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .text-center {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#"><i class="fas fa-leaf"></i>AgriManage</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4 text-center">Agricultural Products Management</h1>
        
        <!-- Add search form -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form class="form-inline" method="GET">
                    <div class="input-group w-100">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, category, or description..." 
                               value="<?= htmlspecialchars($search) ?>">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <?php if ($search): ?>
                                <a href="index.php" class="btn btn-secondary">Clear</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-4 text-right">
                <a href="add.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i>Add Product
                </a>
            </div>
        </div>

        <!-- Add search results count -->
        <?php if ($search): ?>
            <div class="alert alert-info">
                Found <?= $result->num_rows ?> result(s) for "<?= htmlspecialchars($search) ?>"
            </div>
        <?php endif; ?>
        
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>
                        <a href="?sort=new_id&order=<?= $sort_column === 'new_id' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?><?= $search ? '&search='.htmlspecialchars($search) : '' ?>" class="text-white">
                            ID <?= $sort_column === 'new_id' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="?sort=name&order=<?= $sort_column === 'name' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?><?= $search ? '&search='.htmlspecialchars($search) : '' ?>" class="text-white">
                            Name <?= $sort_column === 'name' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="?sort=category&order=<?= $sort_column === 'category' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?><?= $search ? '&search='.htmlspecialchars($search) : '' ?>" class="text-white">
                            Category <?= $sort_column === 'category' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="?sort=price&order=<?= $sort_column === 'price' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?><?= $search ? '&search='.htmlspecialchars($search) : '' ?>" class="text-white">
                            Price <?= $sort_column === 'price' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="?sort=quantity&order=<?= $sort_column === 'quantity' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?><?= $search ? '&search='.htmlspecialchars($search) : '' ?>" class="text-white">
                            Quantity <?= $sort_column === 'quantity' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?>
                        </a>
                    </th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['new_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['category'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <input type="number" name="quantity" value="1" min="1" max="<?= $row['quantity'] ?>">
                            <button type="submit" class="btn btn-success btn-sm">Order</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
            
            // Check for low quantity items and show alert
            const lowQuantityItems = [];
            document.querySelectorAll('.btn-light.disabled').forEach(span => {
                const quantity = parseInt(span.textContent);
                if (quantity < 10) {
                    const productName = span.closest('tr').querySelector('td:nth-child(2)').textContent;
                    lowQuantityItems.push(`${productName} (${quantity} left)`);
                }
            });
            
            if (lowQuantityItems.length > 0) {
                const message = 'Low stock alert!\n\nThe following items are running low:\n' + 
                               lowQuantityItems.join('\n');
                alert(message);
            }
        });
    </script>
</body>
</html>
