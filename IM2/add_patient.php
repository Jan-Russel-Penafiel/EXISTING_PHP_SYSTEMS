<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contact_info = $_POST['contact_info'];

    $stmt = $pdo->prepare("INSERT INTO patients (name, dob, gender, contact_info) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $dob, $gender, $contact_info]);

    echo "Patient added successfully!";
}
?>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="date" name="dob" required>
    <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select>
    <input type="text" name="contact_info" placeholder="Contact Information" required>
    <button type="submit">Add Patient</button>
</form>
