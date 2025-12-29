<?php
session_start();

// Database configuration
$db_config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '0922',
    'database' => 'hrms',
    'charset' => 'utf8mb4'
];

// Create connection with error handling
try {
    $conn = new mysqli(
        $db_config['host'],
        $db_config['username'],
        $db_config['password'],
        $db_config['database']
    );
    
    // Set charset
    $conn->set_charset($db_config['charset']);
    
    // Check connection
    if ($conn->connect_error) {
        error_log("Connection failed: " . $conn->connect_error);
        die("Connection failed. Please try again later.");
    }
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Connection failed. Please try again later.");
}

// Set secure defaults
$conn->query("SET SESSION sql_mode = 'STRICT_ALL_TABLES'");
?>
