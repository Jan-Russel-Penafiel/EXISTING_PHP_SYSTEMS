<?php
session_start();
include('db_connection.php');

if(isset($_POST['approve'])) {
    $dtr_id = $_POST['dtr_id'];
    $query = "UPDATE dtr SET status = 'approved' WHERE id = '$dtr_id'";
    mysqli_query($conn, $query);
}
?>

<!-- HTML Table for Manager to Approve DTR -->
<form method="POST">
    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Approve</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch records needing approval
            $query = "SELECT * FROM dtr WHERE status = 'pending'";
            $result = mysqli_query($conn, $query);
            while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['employee_id']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><button type="submit" name="approve" value="<?php echo $row['id']; ?>">Approve</button></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</form>
