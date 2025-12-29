<?php
include 'config.php';

$stmt = $pdo->query("SELECT * FROM patients");
$patients = $stmt->fetchAll();
?>

<h1>Patients List</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date of Birth</th>
        <th>Gender</th>
        <th>Contact Info</th>
    </tr>
    <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?php echo $patient['id']; ?></td>
            <td><?php echo $patient['name']; ?></td>
            <td><?php echo $patient['dob']; ?></td>
            <td><?php echo $patient['gender']; ?></td>
            <td><?php echo $patient['contact_info']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
