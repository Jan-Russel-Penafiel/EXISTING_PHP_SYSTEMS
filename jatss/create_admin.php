<?php
require_once 'config/database.php';

try {
    $username = 'admin';
    $password = 'admin0922';
    $email = 'admin@example.com';
    $role = 'admin';
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare and execute the insert statement
    $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $hashed_password, $email, $role]);
    
    echo "Admin user created successfully!";
} catch(PDOException $e) {
    echo "Error creating admin user: " . $e->getMessage();
}
?> 