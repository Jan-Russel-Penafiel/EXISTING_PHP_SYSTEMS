<?php
include("database_connection.php");

$query = "SELECT medicine_name FROM medicine_inventory WHERE quantity < 11";
$result = mysqli_query($conn, $query);

$lowStockMedicines = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $lowStockMedicines[] = $row['medicine_name'];
    }
}


// Return the result as JSON
echo json_encode($lowStockMedicines);
?>
