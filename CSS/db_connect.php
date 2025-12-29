<?php
$host = 'localhost';
$dbname = 'sarisari_store';
$username = 'root';
$password = '0922';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_number($number) {
    return is_numeric($number) && $number >= 0;
}

function format_currency($amount) {
    return '₱' . number_format($amount, 2);
}
?>

