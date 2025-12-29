<?php
require_once 'config/db_connect.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM visitors WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$visitor = mysqli_fetch_assoc($result);

// If visitor not found
if (!$visitor) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Details</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .details-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .visitor-details {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .visitor-details .label {
            font-weight: bold;
            color: #555;
        }
        
        .qr-section {
            text-align: center;
            margin: 20px 0;
        }
        
        .qr-section img {
            max-width: 200px;
            margin: 10px 0;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.9em;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-badge.active {
            background-color: #4CAF50;
            color: white;
        }
        
        .status-badge.inactive {
            background-color: #f44336;
            color: white;
        }
        
        .actions {
            margin-top: 20px;
            text-align: center;
        }
        
        .btn {
            padding: 8px 16px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-print {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn-back {
            background-color: #666;
            color: white;
        }
    </style>
</head>
<body>
    <div class="details-container">
        <h2>Visitor Details</h2>
        
        <div class="visitor-details">
            <div class="label">Name:</div>
            <div><?php echo htmlspecialchars($visitor['name']); ?></div>
            
            <div class="label">Email:</div>
            <div><?php echo htmlspecialchars($visitor['email']); ?></div>
            
            <div class="label">Address:</div>
            <div><?php echo htmlspecialchars($visitor['address']); ?></div>
            
            <div class="label">Purpose:</div>
            <div><?php echo htmlspecialchars($visitor['purpose']); ?></div>
            
            <div class="label">Date of Birth:</div>
            <div><?php echo date('Y-m-d', strtotime($visitor['date_of_birth'])); ?></div>
            
            <div class="label">Visit Date:</div>
            <div><?php echo date('Y-m-d H:i:s', strtotime($visitor['visit_date'])); ?></div>
            
            <div class="label">Status:</div>
            <div>
                <span class="status-badge <?php echo $visitor['status'] ? 'active' : 'inactive'; ?>">
                    <?php echo $visitor['status'] ? 'Active' : 'Inactive'; ?>
                </span>
            </div>
        </div>
        
        <div class="qr-section">
            <h3>QR Code</h3>
            <img src="<?php echo htmlspecialchars($visitor['qr_code']); ?>" alt="Visitor QR Code">
        </div>
        
        <div class="actions">
            <a href="print.php?id=<?php echo $visitor['id']; ?>" class="btn btn-print" target="_blank">Print Pass</a>
            <a href="dashboard.php" class="btn btn-back">Back to Dashboard</a>
        </div>
    </div>
</body>
</html> 