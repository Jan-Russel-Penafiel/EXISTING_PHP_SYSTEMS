<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// Pagination logic
$limit = 10; // Number of items per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Initialize filter variables
$search = $_GET['search'] ?? '';
$price_range = $_GET['price_range'] ?? '';
$stock_status = $_GET['stock_status'] ?? '';
$category = $_GET['category'] ?? '';
$vehicle_make = $_GET['vehicle_make'] ?? '';
$sort_by = $_GET['sort_by'] ?? '';

// Build the base query
$query = 'SELECT * FROM motor_parts WHERE 1=1';
$params = [];

// Add search condition if present
if (!empty($_GET['search'])) {
    $query .= ' AND (part_name LIKE :search OR part_number LIKE :search)';
    $params[':search'] = '%' . $_GET['search'] . '%';
}

// Add price range filter
if (!empty($price_range)) {
    switch ($price_range) {
        case 'under_50':
            $query .= ' AND price < 50';
            break;
        case '50_100':
            $query .= ' AND price >= 50 AND price <= 100';
            break;
        case '100_200':
            $query .= ' AND price > 100 AND price <= 200';
            break;
        case 'over_200':
            $query .= ' AND price > 200';
            break;
    }
}

// Add stock status filter
if (!empty($stock_status)) {
    switch ($stock_status) {
        case 'in_stock':
            $query .= ' AND stock > 20';
            break;
        case 'low_stock':
            $query .= ' AND stock >= 5 AND stock <= 20';
            break;
        case 'critical_stock':
            $query .= ' AND stock < 5 AND stock > 0';
            break;
        case 'out_of_stock':
            $query .= ' AND stock = 0';
            break;
    }
}

// Add category filter
if (!empty($category) && $category !== 'all') {
    $query .= ' AND category = ?';
    $params[] = $category;
}

// Add vehicle make filter
if (!empty($vehicle_make) && $vehicle_make !== 'all') {
    $query .= ' AND vehicle_make = ?';
    $params[] = $vehicle_make;
}

// Add sorting
if (!empty($sort_by)) {
    switch ($sort_by) {
        case 'latest':
            $query .= ' ORDER BY created_at DESC';
            break;
        case 'price_low':
            $query .= ' ORDER BY price ASC';
            break;
        case 'price_high':
            $query .= ' ORDER BY price DESC';
            break;
        case 'name_asc':
            $query .= ' ORDER BY part_name ASC';
            break;
        case 'stock_low':
            $query .= ' ORDER BY stock ASC';
            break;
    }
}

// Add pagination
$count_query = str_replace('SELECT *', 'SELECT COUNT(*)', $query);
$stmt = $pdo->prepare($count_query);
$stmt->execute($params);
$total_rows = $stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

$query .= sprintf(' LIMIT %d OFFSET %d', $limit, $offset);

// Execute the final query
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$parts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate critical stock count
$critical_stock_query = 'SELECT COUNT(*) FROM motor_parts WHERE stock < 5';
$critical_stock_stmt = $pdo->prepare($critical_stock_query);
$critical_stock_stmt->execute();
$critical_stock_count = $critical_stock_stmt->fetchColumn();

// Calculate total value
$total_value_query = 'SELECT SUM(price) FROM motor_parts';
$total_value_stmt = $pdo->prepare($total_value_query);
$total_value_stmt->execute();
$total_value = $total_value_stmt->fetchColumn();

// Calculate low stock count
$low_stock_query = 'SELECT COUNT(*) FROM motor_parts WHERE stock >= 5 AND stock <= 20';
$low_stock_stmt = $pdo->prepare($low_stock_query);
$low_stock_stmt->execute();
$low_stock_count = $low_stock_stmt->fetchColumn();

// Add this query with the other dashboard queries
$total_stock_query = 'SELECT SUM(stock) FROM motor_parts';
$total_stock_stmt = $pdo->prepare($total_stock_query);
$total_stock_stmt->execute();
$total_stock = $total_stock_stmt->fetchColumn();

// Fetch recent activity (e.g., latest 5 updates)

// Add this code block right after the database queries at the top of the file
if (isset($_GET['export'])) {
    // Validate export format
    $allowed_formats = ['csv', 'excel', 'pdf'];
    $format = in_array($_GET['export'], $allowed_formats) ? $_GET['export'] : 'csv';
    
    // Use prepared statement for export query
    $stmt = $pdo->prepare('SELECT part_name, part_number, price, stock FROM motor_parts');
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($data)) {
        die('No data available for export');
    }
    
    // Add security headers
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Content-Security-Policy: default-src \'self\'');
    
    switch ($format) {
        case 'csv':
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="motor_parts.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, array_keys($data[0])); // Header row
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
            exit;
            
        case 'excel':
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="motor_parts.xls"');
            echo "<table border='1'>";
            // Header row
            echo "<tr>";
            foreach (array_keys($data[0]) as $header) {
                echo "<th>" . htmlspecialchars($header) . "</th>";
            }
            echo "</tr>";
            // Data rows
            foreach ($data as $row) {
                echo "<tr>";
                foreach ($row as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
            exit;
            
        case 'pdf':
            // Since generating true PDF requires additional libraries,
            // we'll create an HTML file that's formatted for printing
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="motor_parts_export.html"');
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title>Motor Parts Export</title>
                <style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                    @media print {
                        body { padding: 20px; }
                    }
                </style>
            </head>
            <body>
                <h1>Motor Parts Export</h1>
                <table>
                    <tr>
                        <?php foreach (array_keys($data[0]) as $header): ?>
                            <th><?= htmlspecialchars($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td><?= htmlspecialchars($cell) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <p><em>Generated on: <?= date('Y-m-d H:i:s') ?></em></p>
            </body>
            </html>
            <?php
            exit;
    }
}

// Helper function to determine stock status class
function getStockStatusClass($stock) {
    $classes = [
        'in_stock' => 'bg-green-100 text-green-800',
        'low_stock' => 'bg-yellow-100 text-yellow-800',
        'critical_stock' => 'bg-orange-100 text-orange-800',
        'out_of_stock' => 'bg-red-100 text-red-800'
    ];
    
    if ($stock > 20) return $classes['in_stock'];
    if ($stock > 5) return $classes['low_stock'];
    if ($stock > 0) return $classes['critical_stock'];
    return $classes['out_of_stock'];
}

// Assuming a function updatePartQuantity exists to update the quantity in the database
function updatePartQuantity($part, $quantity) {
    // Implement logic to update quantity in database
    // For demonstration purposes, assume it's a simple UPDATE query
    $stmt = $pdo->prepare('UPDATE motor_parts SET stock = stock - ? WHERE part_name = ?');
    $stmt->execute([$quantity, $part]);
    return $stmt->rowCount() > 0;
}

function updateStock($part_name, $quantity) {
    // Assuming there's a database connection established
    global $pdo;

    // Fetch current stock
    $query = "SELECT stock FROM motor_parts WHERE part_name = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$part_name]);
    $current_stock = $stmt->fetchColumn();

    if ($current_stock !== false && $current_stock >= $quantity) {
        // Update the stock
        $new_quantity = $current_stock - $quantity;
        $update_query = "UPDATE motor_parts SET stock = ? WHERE part_name = ?";
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->execute([$new_quantity, $part_name]);
        return true;
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $part = $_POST['part'];
    $quantity = $_POST['quantity'];
    
    if (updateStock($part, $quantity)) {
        echo "Order placed successfully!";
        // Redirect to dashboard for receipt generation
        header('Location: dashboard.php?part=' . urlencode($part) . '&quantity=' . $quantity);
        exit;
    } else {
        echo "Error placing order.";
    }
}

// Assuming you have a function to fetch stock
$stock = getStock();

foreach ($stock as $item) {
    echo "<p>Part: {$item['part_name']} - Stock: {$item['stock']}</p>";
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Add Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add ApexCharts for better charts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Add SweetAlert2 for better alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .animate-fade-in { animation: fadeIn 0.3s ease-in; }
        .animate-slide-in { animation: slideIn 0.3s ease-out; }
        .animate-pulse-subtle { animation: pulseSoft 2s infinite; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideIn {
            from { transform: translateX(-10px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes pulseSoft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* Dark mode styles */
        .dark {
            @apply bg-gray-900;
            color-scheme: dark;
        }
        .dark .glass-effect {
            background: rgba(17, 24, 39, 0.9);
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Mechanical theme colors and effects */
        :root {
            --mechanical-dark: #1a1a1a;
            --mechanical-gray: #2c3e50;
            --steel-blue: #34495e;
            --metallic-silver: #95a5a6;
            --warning-orange: #e67e22;
            --industrial-red: #c0392b;
            --bolt-color: #7f8c8d;
        }

        /* Mechanical Background Pattern */
        body {
            background: 
                /* Rivets pattern */
                radial-gradient(circle at 50% 50%, #2c3e50 2px, transparent 3px) 0 0,
                radial-gradient(circle at 50% 50%, #2c3e50 2px, transparent 3px) 25px 25px,
                /* Blueprint grid */
                linear-gradient(#34495e 1px, transparent 1px),
                linear-gradient(90deg, #34495e 1px, transparent 1px),
                /* Base color */
                #1a1a1a;
            background-size: 50px 50px, 50px 50px, 25px 25px, 25px 25px;
            position: relative;
        }

        /* Gear decorations */
        body::before,
        body::after {
            content: '';
            position: fixed;
            width: 300px;
            height: 300px;
            background: 
                conic-gradient(
                    from 0deg,
                    transparent 0deg 10deg,
                    rgba(52, 73, 94, 0.1) 10deg 170deg,
                    transparent 170deg 180deg
                );
            animation: rotate 60s linear infinite;
            z-index: -1;
        }

        body::before {
            top: -150px;
            left: -150px;
        }

        body::after {
            bottom: -150px;
            right: -150px;
            animation-direction: reverse;
        }

        /* Metallic overlay */
        .glass-effect {
            background: rgba(44, 62, 80, 0.85) !important;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(127, 140, 141, 0.2);
            box-shadow: 
                inset 0 0 15px rgba(0, 0, 0, 0.2),
                0 0 15px rgba(0, 0, 0, 0.3);
        }

        /* Mechanical card style */
        .mechanical-card {
            background: linear-gradient(145deg, #2c3e50, #34495e);
            border: 2px solid #95a5a6;
            box-shadow: 
                inset 0 0 15px rgba(0, 0, 0, 0.3),
                5px 5px 15px rgba(0, 0, 0, 0.4);
            position: relative;
        }

        /* Bolt decoration for cards */
        .mechanical-card::before,
        .mechanical-card::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: #7f8c8d;
            border-radius: 50%;
            border: 2px solid #95a5a6;
        }

        .mechanical-card::before {
            top: -10px;
            left: -10px;
        }

        .mechanical-card::after {
            bottom: -10px;
            right: -10px;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Mechanical button style */
        button, 
        .mechanical-button {
            background: linear-gradient(145deg, #2c3e50, #34495e);
            border: 2px solid #95a5a6;
            box-shadow: 
                inset 0 0 10px rgba(0, 0, 0, 0.2),
                3px 3px 10px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        button:hover,
        .mechanical-button:hover {
            transform: translateY(-2px);
            box-shadow: 
                inset 0 0 15px rgba(0, 0, 0, 0.3),
                5px 5px 15px rgba(0, 0, 0, 0.4);
        }

        /* Table mechanical style */
        table {
            border: 2px solid #95a5a6;
            background: linear-gradient(145deg, #2c3e50, #34495e);
        }

        th {
            background: #1a1a1a;
            color: #95a5a6;
            border-bottom: 2px solid #95a5a6;
        }

        /* Status indicators */
        .status-light {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            box-shadow: 0 0 10px currentColor;
        }

        .status-light.active {
            background-color: #2ecc71;
        }

        .status-light.warning {
            background-color: #e67e22;
        }

        .status-light.danger {
            background-color: #c0392b;
        }

        /* Enhanced Mechanical/Automotive Theme */

        /* Root Variables with Extended Color Palette */
        :root {
            --mechanical-dark: #1a1a1a;
            --mechanical-gray: #2c3e50;
            --steel-blue: #34495e;
            --metallic-silver: #95a5a6;
            --warning-orange: #e67e22;
            --industrial-red: #c0392b;
            --bolt-color: #7f8c8d;
            --chrome: #e8e8e8;
            --carbon-fiber: #282828;
            --gauge-red: #e74c3c;
            --oil-black: #0a0a0a;
            --racing-yellow: #f1c40f;
        }

        /* Enhanced Mechanical Background Pattern */
        body {
            background: 
                /* Rivets pattern */
                radial-gradient(circle at 50% 50%, #2c3e50 2px, transparent 3px) 0 0,
                radial-gradient(circle at 50% 50%, #2c3e50 2px, transparent 3px) 25px 25px,
                /* Blueprint grid */
                linear-gradient(#34495e 1px, transparent 1px),
                linear-gradient(90deg, #34495e 1px, transparent 1px),
                /* Base color */
                #1a1a1a;
            background-size: 50px 50px, 50px 50px, 25px 25px, 25px 25px;
            position: relative;
        }

        /* Improved Gear decorations with more mechanical details */
        body::before,
        body::after {
            content: '';
            position: fixed;
            width: 300px;
            height: 300px;
            background: 
                conic-gradient(
                    from 0deg,
                    transparent 0deg 10deg,
                    rgba(52, 73, 94, 0.1) 10deg 170deg,
                    transparent 170deg 180deg
                ),
                repeating-conic-gradient(
                    from 0deg,
                    rgba(149, 165, 166, 0.1) 0deg 30deg,
                    transparent 30deg 60deg
                );
            animation: rotate 60s linear infinite;
            z-index: -1;
            filter: drop-shadow(0 0 15px rgba(0, 0, 0, 0.3));
        }

        /* Carbon Fiber Pattern */
        .carbon-fiber {
            background: 
                linear-gradient(45deg, #2c3e50 25%, transparent 25%, transparent 75%, #2c3e50 75%, #2c3e50),
                linear-gradient(45deg, #2c3e50 25%, transparent 25%, transparent 75%, #2c3e50 75%, #2c3e50);
            background-color: var(--carbon-fiber);
            background-size: 10px 10px;
            background-position: 0 0, 5px 5px;
        }

        /* Chrome Effect */
        .chrome-effect {
            background: linear-gradient(
                135deg,
                var(--chrome) 0%,
                #ffffff 25%,
                var(--chrome) 50%,
                #d1d1d1 75%,
                var(--chrome) 100%
            );
            position: relative;
            overflow: hidden;
        }

        .chrome-effect::after {
            content: '';
            position: absolute;
            top: -150%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom,
                rgba(255, 255, 255, 0.5) 0%,
                rgba(255, 255, 255, 0.2) 100%
            );
            transform: rotate(30deg);
            animation: chrome-shine 3s infinite;
        }

        /* Dashboard-style Card */
        .dashboard-card {
            background: linear-gradient(145deg, var(--mechanical-dark), var(--oil-black));
            border: 2px solid var(--chrome);
            border-radius: 15px;
            box-shadow: 
                inset 0 0 20px rgba(255, 255, 255, 0.1),
                0 0 15px rgba(0, 0, 0, 0.5);
            padding: 20px;
            position: relative;
        }

        /* Speedometer-style Gauge */
        .speedometer {
            background: radial-gradient(circle at center, 
                var(--mechanical-dark) 0%,
                var(--oil-black) 80%
            );
            border: 3px solid var(--chrome);
            border-radius: 50%;
            position: relative;
            overflow: hidden;
        }

        .speedometer::before {
            content: '';
            position: absolute;
            width: 4px;
            height: 50%;
            background: var(--gauge-red);
            bottom: 50%;
            left: calc(50% - 2px);
            transform-origin: bottom center;
            animation: gauge-rotate 2s ease-in-out infinite;
        }

        /* Warning Light Effect */
        .warning-light {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: var(--warning-orange);
            box-shadow: 
                0 0 5px var(--warning-orange),
                0 0 10px var(--warning-orange),
                0 0 15px var(--warning-orange);
            animation: warning-blink 1s infinite;
        }

        /* Metallic Button with Racing Stripe */
        .racing-button {
            background: linear-gradient(145deg, var(--mechanical-gray), var(--steel-blue));
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .racing-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 100%;
            background: var(--racing-yellow);
            opacity: 0.7;
        }

        /* Bolt Corner Decorations */
        .bolt-corner {
            position: relative;
        }

        .bolt-corner::before,
        .bolt-corner::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: var(--bolt-color);
            border-radius: 50%;
            border: 2px solid var(--chrome);
            box-shadow: 
                inset 0 0 2px rgba(0, 0, 0, 0.5),
                0 0 5px rgba(0, 0, 0, 0.3);
        }

        /* New Animations */
        @keyframes chrome-shine {
            0% { transform: translateX(-200%) rotate(30deg); }
            100% { transform: translateX(200%) rotate(30deg); }
        }

        @keyframes gauge-rotate {
            0% { transform: rotate(-120deg); }
            50% { transform: rotate(120deg); }
            100% { transform: rotate(-120deg); }
        }

        @keyframes warning-blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Enhanced Table with Metallic Header */
        .mechanical-table th {
            background: linear-gradient(
                to bottom,
                var(--mechanical-gray) 0%,
                var(--steel-blue) 100%
            );
            color: var(--chrome);
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            border-bottom: 2px solid var(--chrome);
        }

        /* Dashboard Display Text */
        .dashboard-text {
            font-family: 'Digital-7', monospace;
            color: var(--chrome);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        /* LED Display Effect */
        .led-display {
            background: var(--mechanical-dark);
            color: #00ff00;
            font-family: 'Digital-7', monospace;
            padding: 10px;
            border: 1px solid var(--chrome);
            box-shadow: 
                inset 0 0 10px rgba(0, 255, 0, 0.2),
                0 0 5px rgba(0, 255, 0, 0.1);
        }

        /* Tire Tread Pattern */
        .tire-pattern {
            background-image: 
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 10px,
                    rgba(0, 0, 0, 0.1) 10px,
                    rgba(0, 0, 0, 0.1) 20px
                );
        }

        /* Enhanced Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
            background: var(--mechanical-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: 
                linear-gradient(var(--mechanical-gray), var(--steel-blue)),
                linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.1) 50%, transparent 100%);
            border: 2px solid var(--chrome);
            border-radius: 6px;
        }

        /* Status Indicator Panel */
        .status-panel {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 10px;
            padding: 15px;
            background: var(--mechanical-dark);
            border: 2px solid var(--chrome);
            border-radius: 10px;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Tire Tread Pattern */
        .tire-pattern {
            background-image: 
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 10px,
                    rgba(0, 0, 0, 0.1) 10px,
                    rgba(0, 0, 0, 0.1) 20px
                );
        }

        /* Enhanced Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
            background: var(--mechanical-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: 
                linear-gradient(var(--mechanical-gray), var(--steel-blue)),
                linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.1) 50%, transparent 100%);
            border: 2px solid var(--chrome);
            border-radius: 6px;
        }

        /* Bolt Corner Decorations */
        .bolt-corner {
            position: relative;
        }

        .bolt-corner::before,
        .bolt-corner::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: var(--bolt-color);
            border-radius: 50%;
            border: 2px solid var(--chrome);
            box-shadow: 
                inset 0 0 2px rgba(0, 0, 0, 0.5),
                0 0 5px rgba(0, 0, 0, 0.3);
        }

        /* Enhanced Table with Metallic Header */
        .mechanical-table th {
            background: linear-gradient(
                to bottom,
                var(--mechanical-gray) 0%,
                var(--steel-blue) 100%
            );
            color: var(--chrome);
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            border-bottom: 2px solid var(--chrome);
        }

        /* Improved Card Animations */
        .dashboard-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                inset 0 0 25px rgba(255, 255, 255, 0.1),
                0 5px 25px rgba(0, 0, 0, 0.6);
        }

        /* Neon Glow Effects */
        .neon-glow {
            box-shadow:
                0 0 5px #fff,
                0 0 10px #fff,
                0 0 15px var(--racing-yellow),
                0 0 20px var(--racing-yellow);
            animation: neon-pulse 1.5s ease-in-out infinite alternate;
        }

        @keyframes neon-pulse {
            from { opacity: 0.8; }
            to { opacity: 1; }
        }

        /* Digital Counter Effect */
        .digital-counter {
            font-family: 'Digital-7', monospace;
            background: var(--mechanical-dark);
            padding: 0.5rem 1rem;
            border-radius: 4px;
            border: 1px solid var(--chrome);
            color: #00ff00;
            text-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
        }

        /* Holographic Display Effect */
        .holographic {
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.1) 0%,
                rgba(255, 255, 255, 0.05) 50%,
                rgba(255, 255, 255, 0.1) 100%
            );
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: hologram 10s linear infinite;
        }

        @keyframes hologram {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 200%; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen transition-colors duration-200" 
      x-data="{ 
          showFilters: false, 
          showNotifications: false, 
          darkMode: localStorage.getItem('darkMode') === 'true',
          showExportMenu: false,
          currentView: 'table', // 'table' or 'grid',
          init() {
              this.$watch('darkMode', val => {
                  localStorage.setItem('darkMode', val)
                  if (val) {
                      document.documentElement.classList.add('dark')
                  } else {
                      document.documentElement.classList.remove('dark')
                  }
              })
              if (this.darkMode) {
                  document.documentElement.classList.add('dark')
              }
          }
      }"
      :class="{ 'dark': darkMode }">

    <!-- Quick Tutorial Overlay -->
    <div x-data="{ 
        show: localStorage.getItem('tutorialSeen') === null,
        dismissTutorial() {
            this.show = false;
            localStorage.setItem('tutorialSeen', 'true');
        }
    }" 
        x-show="show" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
        style="display: none;">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 max-w-md mx-4 animate-fade-in"
             @click.away="dismissTutorial()">
            <h3 class="text-xl font-bold mb-4 dark:text-white">Welcome to Motor Parts Hub!</h3>
            <div class="space-y-4">
                <p class="text-gray-600 dark:text-gray-300">Here's a quick tour of the new features:</p>
                <ul class="list-disc list-inside space-y-2 text-gray-600 dark:text-gray-300">
                    <li>Dark mode support</li>
                    <li>Advanced filtering options</li>
                    <li>Real-time notifications</li>
                    <li>Bulk actions for multiple items</li>
                    <li>Export data in multiple formats</li>
                </ul>
                <button @click="dismissTutorial()" 
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Got it!
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications Container -->
    <div class="fixed top-4 right-4 z-50 space-y-2">
        <template x-for="(toast, index) in $store.toasts" :key="toast.id">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 flex items-center space-x-3 animate-fade-in"
                 :class="{
                     'border-l-4 border-green-500': toast.type === 'success',
                     'border-l-4 border-red-500': toast.type === 'error',
                     'border-l-4 border-blue-500': toast.type === 'info'
                 }">
                <div x-text="toast.message" class="text-sm"></div>
                <button @click="$store.toasts.splice(index, 1)" class="text-gray-400 hover:text-gray-600">×</button>
            </div>
        </template>
    </div>

    <!-- Top Navigation Bar -->
    <nav class="glass-effect sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Left side -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                        <h1 class="text-xl font-bold text-gray-800">Motor Parts Hub</h1>
                    </div>
                </div>

                <!-- Right side -->
                <div class="flex items-center space-x-4">
                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode" class="p-2 rounded-full hover:bg-gray-100">
                        <svg x-show="!darkMode" class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                        <svg x-show="darkMode" class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>

                    <!-- Notifications -->
                    <div class="relative">
                        <button @click="showNotifications = !showNotifications" class="p-2 rounded-full hover:bg-gray-100 relative">
                            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full"></span>
                        </button>

                        <!-- Notifications Panel -->
                        <div x-show="showNotifications" 
                             @click.away="showNotifications = false"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg py-2 animate-fade-in">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <h3 class="font-semibold text-gray-900">Notifications</h3>
                            </div>
                            <!-- Notification Items -->
                            <div class="max-h-64 overflow-y-auto">
                                <template x-for="notification in $store.notifications" :key="notification.id">
                                    <a href="#" class="px-4 py-3 hover:bg-gray-50 flex items-start space-x-3">
                                        <span class="h-2 w-2 mt-2 bg-blue-500 rounded-full"></span>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900" x-text="notification.title"></p>
                                            <p class="text-sm text-gray-500" x-text="notification.message"></p>
                                            <p class="text-xs text-gray-400 mt-1" x-text="notification.time"></p>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile -->
                    <div class="flex items-center space-x-3">
                        <img class="h-8 w-8 rounded-full object-cover" 
                             src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username'] ?? 'User') ?>&background=random" 
                             alt="Profile">
                        <div class="hidden md:block">
                            <p class="text-sm font-medium text-gray-700"><?= $_SESSION['username'] ?? 'User' ?></p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <a href="logout.php" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Dashboard Stats with Enhanced Visuals -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="dashboard-card bolt-corner holographic">
                <div class="flex items-center justify-between">
                    <div class="speedometer neon-glow">
                        <canvas id="gaugeChart1" width="100" height="100"></canvas>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-metallic-silver">Total Parts</h3>
                        <p class="digital-counter"><?= $total_rows ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Add Stock Status Card -->
            <div class="dashboard-card bolt-corner holographic">
                <div class="flex items-center justify-between">
                    <div class="status-panel">
                        <div class="led-display">
                            <span class="text-sm">Critical Stock</span>
                            <p class="text-xl"><?= $critical_stock_count ?? 0 ?></p>
                        </div>
                    </div>
                    <div class="warning-light <?= ($critical_stock_count ?? 0) > 0 ? 'active' : '' ?>"></div>
                </div>
            </div>
            
            <!-- Add Value Card -->
            <div class="dashboard-card bolt-corner holographic">
                <div class="flex items-center justify-between">
                    <div class="chrome-effect p-4 rounded-lg">
                        <span class="text-sm">Total Value</span>
                        <p class="digital-counter">$<?= number_format($total_value ?? 0, 2) ?></p>
                    </div>
                </div>
            </div>

            <!-- Inside the dashboard stats grid -->
            <div class="dashboard-card bolt-corner holographic">
                <div class="flex items-center justify-between">
                    <div class="chrome-effect p-4 rounded-lg">
                        <span class="text-sm">Total Stock</span>
                        <p class="digital-counter"><?= number_format($total_stock ?? 0) ?></p>
                    </div>
                    <div class="speedometer neon-glow">
                        <canvas id="gaugeChart2" width="100" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Interactive Quick Stats Bar -->
        <div class="status-panel tire-pattern mb-6">
            <div class="grid grid-cols-4 gap-4">
                <div class="status-indicator neon-glow">
                    <span class="status-light active"></span>
                    <div class="text-sm">
                        <span class="text-gray-400">System Status</span>
                        <p class="digital-counter">ONLINE</p>
                    </div>
                </div>
                <div class="status-indicator">
                    <span class="status-light warning"></span>
                    <div class="text-sm">
                        <span class="text-gray-400">Low Stock Items</span>
                        <p class="digital-counter"><?= $low_stock_count ?? 0 ?></p>
                    </div>
                </div>
　
　
            </div>
        </div>

        <!-- View Toggle and Bulk Actions -->
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center space-x-4">
                <button @click="currentView = 'table'" 
                        :class="{ 'text-blue-600': currentView === 'table' }"
                        class="p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                </button>
                <button @click="currentView = 'grid'"
                        :class="{ 'text-blue-600': currentView === 'grid' }"
                        class="p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Search and Filters Section -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex flex-col space-y-4">
                <!-- Search Bar -->
                <div class="flex flex-col sm:flex-row justify-between gap-4">
                    <form method="GET" action="" class="flex-1">
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input type="text" 
                                       name="search" 
                                       placeholder="Search by part name, number, or description..." 
                                       value="<?= htmlspecialchars($search) ?>"
                                       class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                <svg class="h-5 w-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a2 2 0 113-3 2 2 0 01-3 3v1m-6 4h12a2 2 0 002-2v1a2 2 0 00-1-1H8a2 2 0 00-1 1v1a2 2 0 002 2m0-5h7a2 2 0 012 2v1a2 2 0 01-2 2H3a2 2 0 01-2-2v-1a2 2 0 012-2m0-9V5a2 2 0 012-2h6a2 2 0 012 2v1a2 2 0 01-2 2H3a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a2 2 0 113-3 2 2 0 01-3 3v1m-6 4h12a2 2 0 002-2v1a2 2 0 00-1-1H8a2 2 0 00-1 1v1a2 2 0 002 2m0-5h7a2 2 0 012 2v1a2 2 0 01-2 2H3a2 2 0 01-2-2v-1a2 2 0 012-2m0-9V5a2 2 0 012-2h6a2 2 0 012 2v1a2 2 0 01-2 2H3a2 2 0 01-2-2z"></path>
                                </svg>
                                Search
                            </button>
                        </div>
                    </form>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button @click="showFilters = !showFilters" 
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            Filters
                        </button>
                        <a href="add_part.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Part
                        </a>
                    </div>
                </div>

                <!-- Advanced Filters Panel -->
                <div x-show="showFilters" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="bg-gray-50 p-6 rounded-lg mt-4">
                    <form method="GET" action="" id="filterForm">
                        <!-- Preserve search parameter if it exists -->
                        <?php if (!empty($_GET['search'])): ?>
                            <input type="hidden" name="search" value="<?= htmlspecialchars($_GET['search']) ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Price Range</label>
                                <select name="price_range" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="">All Prices</option>
                                    <option value="under_50" <?= $price_range === 'under_50' ? 'selected' : '' ?>>Under $50</option>
                                    <option value="50_100" <?= $price_range === '50_100' ? 'selected' : '' ?>>$50 - $100</option>
                                    <option value="100_200" <?= $price_range === '100_200' ? 'selected' : '' ?>>$100 - $200</option>
                                    <option value="over_200" <?= $price_range === 'over_200' ? 'selected' : '' ?>>Over $200</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Stock Status</label>
                                <select name="stock_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="">All Status</option>
                                    <option value="in_stock" <?= $stock_status === 'in_stock' ? 'selected' : '' ?>>In Stock (>20)</option>
                                    <option value="low_stock" <?= $stock_status === 'low_stock' ? 'selected' : '' ?>>Low Stock (5-20)</option>
                                    <option value="critical_stock" <?= $stock_status === 'critical_stock' ? 'selected' : '' ?>>Critical Stock (<5)</option>
                                    <option value="out_of_stock" <?= $stock_status === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                                </select>
                            </div>
                          
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                                <select name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="latest">Latest First</option>
                                    <option value="price_low">Price: Low to High</option>
                                    <option value="price_high">Price: High to Low</option>
                                    <option value="name_asc">Name: A to Z</option>
                                    <option value="stock_low">Stock: Low to High</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end mt-4 space-x-2">
                            <button class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Reset Filters</button>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Apply Filters</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Enhanced Table/Grid View -->
        <div x-show="currentView === 'table'" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
            <table class="mechanical-table min-w-full divide-y divide-gray-200">
                <thead class="bg-mechanical-dark">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Part Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Part Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php foreach ($parts as $part): ?>
                    <tr class="hover:bg-mechanical-gray transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($part['part_name']) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($part['part_number']) ?></div>
                        </td>
                     
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">$<?= number_format($part['price'], 2) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <span class="status-light <?= getStockStatusClass($part['stock']) ?>"></span>
                                <span class="digital-counter"><?= $part['stock'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex space-x-2">
                                <button onclick="editPart(<?= $part['id'] ?>)" 
                                        class="text-blue-600 hover:text-blue-900 transition-colors">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button onclick="deletePart(<?= $part['id'] ?>)" 
                                        class="text-red-600 hover:text-red-900 transition-colors">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Grid View -->
        <div x-show="currentView === 'grid'" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($parts as $part): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex justify-between items-start">
                    <div class="flex space-x-2">
                        <button onclick="editPart(<?= $part['id'] ?>)" 
                                class="text-gray-400 hover:text-blue-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                </path>
                            </svg>
                        </button>
                        <button onclick="deletePart(<?= $part['id'] ?>)" 
                                class="text-gray-400 hover:text-red-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($part['part_name']) ?></h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($part['part_number']) ?></p>
                    <div class="mt-2 flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-900 dark:text-white">$<?= number_format($part['price'], 2) ?></span>
                        <span class="px-2 py-1 text-xs rounded-full <?= getStockStatusClass($part['stock']) ?>">
                            Stock: <?= $part['stock'] ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Enhanced Pagination -->
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                Showing <span class="font-medium"><?= ($page - 1) * $limit + 1 ?></span> to 
                <span class="font-medium"><?= min($page * $limit, $total_rows) ?></span> of 
                <span class="font-medium"><?= $total_rows ?></span> results
            </div>
            
            <div class="flex justify-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=<?= $page - 1 ?>&search=<?= htmlspecialchars($search) ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                        Previous
                    </a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <a href="index.php?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>" 
                       class="inline-flex items-center px-4 py-2 border rounded-lg text-sm font-medium <?= $i == $page 
                           ? 'bg-blue-600 text-white border-blue-600 hover:bg-blue-700' 
                           : 'text-gray-700 border-gray-300 bg-white hover:bg-gray-50' ?> transition duration-150">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=<?= $page + 1 ?>&search=<?= htmlspecialchars($search) ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                        Next
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Export Menu -->
    <div x-show="showExportMenu" 
         @click.away="showExportMenu = false"
         class="fixed bottom-20 right-8 bg-white rounded-lg shadow-lg">
        <div class="p-2">
            <a href="?export=csv<?= isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : '' ?>" 
               class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded">
                Export as CSV
            </a>
            <a href="?export=excel<?= isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : '' ?>" 
               class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded">
                Export as Excel
            </a>
            <a href="?export=pdf<?= isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : '' ?>" 
               class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded">
                Export as PDF
            </a>
        </div>
    </div>

    <!-- Quick Action Floating Buttons -->
    <div class="fixed bottom-8 right-8 flex flex-col space-y-2">
        <button @click="showExportMenu = !showExportMenu" 
                class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-200">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                </path>
            </svg>
        </button>
        <button onclick="window.location.href='add_part.php'" 
                class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-200"
                title="Add New Part">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
        </button>
    </div>

    <!-- Initialize Charts and Other Scripts -->
    <script>
        // Toast notification store
        document.addEventListener('alpine:init', () => {
            Alpine.store('toasts', [])
        })

        // Mini chart initialization with better styling
        const ctx = document.getElementById('miniChart1').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    data: [65, 59, 80, 81, 56, 55],
                    borderColor: '#3B82F6',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    fill: true,
                    backgroundColor: 'rgba(59, 130, 246, 0.1)'
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { display: false },
                    y: { display: false }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Function to show toast notifications
        function showToast(message, type = 'info') {
            Alpine.store('toasts').push({ id: Date.now(), message, type })
            setTimeout(() => {
                Alpine.store('toasts').shift()
            }, 3000)
        }

        // Function to handle exports
        function exportData(format) {
            showToast(`Exporting data as ${format.toUpperCase()}...`, 'info')
            // Implement actual export logic here
        }

        // Initialize tooltips
        document.querySelectorAll('.tooltip').forEach(el => {
            new tippy(el, {
                content: el.getAttribute('title'),
                placement: 'top'
            })
        })

        // Function to handle delete operation with SweetAlert2 confirmation
        function deletePart(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`delete_part.php?id=${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.message || 'Error deleting part')
                        }
                        return data
                    })
                    .catch(error => {
                        Swal.showValidationMessage(error.message)
                    })
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Part has been deleted successfully.',
                        icon: 'success'
                    }).then(() => {
                        // Reload the page or remove the element from DOM
                        window.location.reload()
                    })
                }
            })
        }

        // Add JavaScript function for editing parts
        function editPart(id) {
            window.location.href = `edit_part.php?id=${id}`;
        }

        // Add proper error handling for delete operations
        async function deletePart(id) {
            try {
                const result = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!'
                });

                if (result.isConfirmed) {
                    const response = await fetch(`delete_part.php?id=${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        }
                    });

                    if (!response.ok) throw new Error('Network response was not ok');
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        await Swal.fire('Deleted!', 'Part has been deleted successfully.', 'success');
                        window.location.reload();
                    } else {
                        throw new Error(data.message || 'Error deleting part');
                    }
                }
            } catch (error) {
                console.error('Delete operation failed:', error);
                Swal.fire('Error!', error.message, 'error');
            }
        }

        // Fetch notifications from the server
        async function fetchNotifications(retries = 3) {
            for (let i = 0; i < retries; i++) {
                try {
                    const response = await fetch('fetch_notifications.php');
                    if (!response.ok) throw new Error('Network response was not ok');
                    
                    const notifications = await response.json();
                    Alpine.store('notifications', notifications);
                    return;
                } catch (error) {
                    console.error(`Attempt ${i + 1} failed:`, error);
                    if (i === retries - 1) throw error;
                    await new Promise(resolve => setTimeout(resolve, 1000 * (i + 1)));
                }
            }
        }

        // Initialize Alpine.js store for notifications
        document.addEventListener('alpine:init', () => {
            Alpine.store('notifications', []);
            fetchNotifications(); // Fetch notifications on page load
        });

        function createGauge(canvasId, value, maxValue) {
            const canvas = document.getElementById(canvasId);
            const ctx = canvas.getContext('2d');
            const percentage = value / maxValue;
            
            // Draw gauge
            ctx.beginPath();
            ctx.arc(50, 50, 40, Math.PI, 2 * Math.PI);
            ctx.lineWidth = 10;
            ctx.strokeStyle = 'rgba(127, 140, 141, 0.2)';
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(50, 50, 40, Math.PI, Math.PI + (percentage * Math.PI));
            ctx.lineWidth = 10;
            ctx.strokeStyle = '#e67e22';
            ctx.stroke();

            // Add value text
            ctx.fillStyle = '#fff';
            ctx.font = '16px Arial';
            ctx.textAlign = 'center';
            ctx.fillText(`${Math.round(percentage * 100)}%`, 50, 65);
        }

        // Initialize gauges
        createGauge('gaugeChart1', <?= $total_rows ?>, 1000); // Adjust max value as needed
        createGauge('gaugeChart2', <?= $total_stock ?>, 10000); // Adjust max value as needed

        // Add smooth value counter animation
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const current = Math.floor(progress * (end - start) + start);
                element.textContent = current.toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Initialize all digital counters with animation
        document.querySelectorAll('.digital-counter').forEach(counter => {
            const value = parseInt(counter.textContent.replace(/[^0-9]/g, ''));
            animateValue(counter, 0, value, 1000);
        });

        // Enhanced gauge initialization
        function initializeGauges() {
            const gauges = document.querySelectorAll('canvas[id^="gaugeChart"]');
            gauges.forEach(gauge => {
                createEnhancedGauge(gauge.id, parseInt(gauge.dataset.value), parseInt(gauge.dataset.max));
            });
        }

        // Call initialization
        document.addEventListener('DOMContentLoaded', () => {
            initializeGauges();
        });
    </script>
</body>
</html>
