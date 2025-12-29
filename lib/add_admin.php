<?php
include 'config.php';

$username = 'admin'; // Change this to your desired username
$password = '0922'; // Change this to your desired password

$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    echo "Admin user created successfully";
} else {
    echo "Error creating admin user: " . $conn->error;
}
?> 