<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "0922";
$dbname = "csms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // Validate input
    if (empty($name) || empty($price) || empty($quantity)) {
        $_SESSION['errors'] = ["All fields are required."];
        header("Location: manage_menu.php");
        exit;
    }

    $price = (float)$price;
    $quantity = (int)$quantity;

    // Insert the new dish into the menu
    $sql = "INSERT INTO menu (name, price, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $name, $price, $quantity);

    if ($stmt->execute()) {
        $_SESSION['success'] = "New dish added successfully!";
    } else {
        $_SESSION['errors'] = ["Failed to add new dish."];
    }

    header("Location: manage_menu.php");
    exit;
}

$conn->close();
?>
