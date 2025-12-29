<?php
require_once 'config/db_connect.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM visitors WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $visitor = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Visitor Pass</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="print-container">
        <h2>Visitor Pass</h2>
        <div class="visitor-info">
            <p><strong>Name:</strong> <?php echo $visitor['name']; ?></p>
            <p><strong>Purpose:</strong> <?php echo $visitor['purpose']; ?></p>
            <p><strong>Date:</strong> <?php echo date('Y-m-d H:i:s', strtotime($visitor['visit_date'])); ?></p>
        </div>
        <div class="qr-code">
            <img src="<?php echo $visitor['qr_code']; ?>" alt="QR Code">
        </div>
        <button onclick="window.print()">Print Pass</button>
    </div>
</body>
</html> 