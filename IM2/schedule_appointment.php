<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, appointment_date, reason) VALUES (?, ?, ?)");
    $stmt->execute([$patient_id, $appointment_date, $reason]);

    echo "Appointment scheduled successfully!";
}
?>

<form method="POST">
    <input type="number" name="patient_id" placeholder="Patient ID" required>
    <input type="datetime-local" name="appointment_date" required>
    <input type="text" name="reason" placeholder="Reason for Appointment" required>
    <button type="submit">Schedule Appointment</button>
</form>
