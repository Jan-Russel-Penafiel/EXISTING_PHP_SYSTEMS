<?php
include("database_connection.php");

// Function to delete a product
function deleteData($conn, $id) {
    $qry = "DELETE FROM products WHERE id ='$id'";
    $delete_result = mysqli_query($conn, $qry);
    
    if ($delete_result) {
        return true; // Deletion successful
    } else {
        return false; // Deletion failed
    }
}

// Check if the ID parameter is set and not empty
if(isset($_GET['id']) && !empty($_GET['id'])) {
    // Get the ID of the product to be deleted
    $id = $_GET['id'];

    // Attempt to delete the product
    if (deleteData($conn, $id)) {
        // If successful, display a success message
        echo '<script type="text/javascript">alert("Data ' . $id . ' successfully deleted!");</script>';
    } else {
        // If deletion failed, display an error message
        echo '<script type="text/javascript">alert("Data ' . $id . ' was unable to delete!");</script>';
    }
}

// Fetch products from database
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<style>
    /* Table styling */
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    /* Button styling */
    button {
        background-color: #4CAF50;
        color: white;
        padding: 6px 10px;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }

    button:hover {
        background-color: #45a049;
    }
</style>
<!-- Display products in a table -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Code</th>
        <th>Quantity</th>
        <th>Buying Price</th>
        <th>Selling Price</th>
        <th>Quantity Alert</th>
        <th>Tax</th>
        <th>Category ID</th>
        <th>Unit Status</th>
        <th>Action</th>
    </tr>
    <?php
    // Loop through each product and display in a table row
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>". $row["code"] ."</td>";
        echo "<td>". $row["quantity"] ."</td>";
        echo "<td>". $row["buying_price"] ."</td>";
        echo "<td>". $row["selling_price"] ."</td>";
        echo "<td>" . $row['quantity_alert'] . "</td>";
        echo "<td>" . $row['tax'] . "</td>";
        echo "<td>" . $row['category_id'] . "</td>";
        echo "<td>" . $row['unit_status'] . "</td>";
        
        // Pass the product ID to the JavaScript function for deletion
        echo "<td><button onclick=\"deleteDataAJAX(" . $row['id'] . ")\">Delete</button></td>";
        echo "</tr>";
    }
    ?>
</table>

<!-- JavaScript function to handle row deletion with AJAX -->
<script>
function deleteDataAJAX(id) {
    // Confirm with the user before deleting
    if(confirm("Are you sure you want to delete this data?")) {
        // Send an AJAX request to delete the product
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Check the response from the server
                if (this.responseText.trim() === 'success') {
                    // If successful, remove the row from the table
                    var row = document.getElementById("row_" + id);
                    row.parentNode.removeChild(row);
                    alert("Data deleted successfully!");
                } else {
                    // If deletion failed, show an error message
                    alert("Error deleting data!");
                }
            }
        };
        xhttp.open("GET", "delete_products.php?id=" + id, true);
        xhttp.send();
    }
}
</script>


