<?php
$host = 'localhost';
$dbname = 'motor_parts_db';
$username = 'root';
$password = '0922';
session_start();

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function getStock() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT part_name, stock FROM motor_parts');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
