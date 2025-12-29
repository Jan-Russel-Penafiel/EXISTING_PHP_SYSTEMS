<?php
require_once 'config/db_connect.php';

// Admin user details
$username = 'admin';
$password = '0922';
$role = 'administrator';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if admin already exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if (!$stmt->fetch()) {
        // Create admin user
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hashed_password, $role]);
        echo "Admin user created successfully!";
    } else {
        echo "Admin user already exists!";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 