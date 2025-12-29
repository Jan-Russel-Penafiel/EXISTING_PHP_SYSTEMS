<?php
require_once 'config/db_connect.php';

$username = 'root';
$password = password_hash('123', PASSWORD_DEFAULT);
$role = 'loan_officer';

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $password, $role]);

echo "Admin user created successfully!";
?> 