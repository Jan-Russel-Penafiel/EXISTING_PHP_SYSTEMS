<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<h1>Welcome to EHR System</h1>
<p>You are logged in as <?php echo $_SESSION['role']; ?></p>
<a href="add_patient.php">Add Patient</a>
<a href="view_patients.php">View Patients</a>
<a href="schedule_appointment.php">Schedule Appointment</a>
<a href="view_appointments.php">View Appointments</a>
<a href="add_medication.php">Add Medication</a>
<a href="view_medications.php">View Medications</a>
<a href="logout.php">Logout</a>
