<?php
include 'config.php';

$stmt = $pdo->query("SELECT m.*, p.name AS patient_name FROM medications m JOIN patients p ON m.patient_id = p.id");
$medications = $stmt->fetchAll();
?>

<h1>Medications List</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Patient Name</th>
        <th>Medication Name</th>
        <th>Dosage</th>
        <th>Start Date</th>
        <th>End Date</th>
    </tr>
    <?php foreach ($medications as $medication): ?>
        <tr>
            <td><?php echo $medication['id']; ?></td>
            <td><?php echo $medication['patient_name']; ?></td>
            <td><?php echo $medication['medication_name']; ?></td>
            <td><?php echo $medication['dosage']; ?></td>
            <td><?php echo $medication['start_date']; ?></td>
            <td><?php echo $medication['end_date']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
