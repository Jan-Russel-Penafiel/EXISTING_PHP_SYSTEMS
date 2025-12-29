<?php
session_start();
require_once 'config/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No customer ID provided";
    header('Location: customers.php');
    exit();
}

$customer_id = $_GET['id'];

// Verify user has permission to delete this customer
if ($_SESSION['role'] != 'administrator') {
    $stmt = $conn->prepare("SELECT assigned_officer_id FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $customer = $stmt->fetch();
    
    if (!$customer || $customer['assigned_officer_id'] != $_SESSION['user_id']) {
        $_SESSION['error'] = "You don't have permission to delete this customer";
        header('Location: customers.php');
        exit();
    }
}

// Perform the deletion
try {
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    
    $_SESSION['success'] = "Customer successfully deleted";
} catch (PDOException $e) {
    $_SESSION['error'] = "Error deleting customer: " . $e->getMessage();
}

header('Location: customers.php');
exit();
?> 