<?php
include 'config.php';

$stmt = $pdo->query("SELECT a.*, p.name AS patient_name FROM appointments a JOIN patients p ON a.patient_id = p.id");
$appointments = $stmt->fetchAll();
?>

<h1>Appointments List</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Patient Name</th>
        <th>Appointment Date</th>
        <th>Reason</th>
        <th>Status</th>
    </tr>
    <?php foreach ($appointments as $appointment): ?>
        <tr>
            <td><?php echo $appointment['id']; ?></td>
            <td><?php echo $appointment['patient_name']; ?></td>
            <td><?php echo $appointment['appointment_date']; ?></td>
            <td><?php echo $appointment['reason']; ?></td>
            <td><?php echo $appointment['status']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
