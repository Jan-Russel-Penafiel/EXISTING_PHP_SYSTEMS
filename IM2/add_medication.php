<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $medication_name = $_POST['medication_name'];
    $dosage = $_POST['dosage'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $stmt = $pdo->prepare("INSERT INTO medications (patient_id, medication_name, dosage, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $medication_name, $dosage, $start_date, $end_date]);

    echo "Medication added successfully!";
}
?>

<form method="POST">
    <input type="number" name="patient_id" placeholder="Patient ID" required>
    <input type="text" name="medication_name" placeholder="Medication Name" required>
    <input type="text" name="dosage" placeholder="Dosage" required>
    <input type="date" name="start_date" required>
    <input type="date" name="end_date" required>
    <button type="submit">Add Medication</button>
</form>
