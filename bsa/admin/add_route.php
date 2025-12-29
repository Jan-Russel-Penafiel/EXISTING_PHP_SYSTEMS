<?php
session_start();
require_once '../config/database.php';

// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header('Location: manage_routes.php?error=' . urlencode('Invalid CSRF token'));
    exit();
}

try {
    // Validate required inputs
    if (empty($_POST['route_name']) || empty($_POST['start_location']) || empty($_POST['end_location'])) {
        throw new Exception("Route name, start location, and end location are required");
    }

    // Sanitize inputs
    $route_name = filter_var($_POST['route_name'], FILTER_SANITIZE_STRING);
    $start_location = filter_var($_POST['start_location'], FILTER_SANITIZE_STRING);
    $end_location = filter_var($_POST['end_location'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'] ?? '', FILTER_SANITIZE_STRING);

    // Validate input lengths
    if (strlen($route_name) < 3) {
        throw new Exception("Route name must be at least 3 characters long");
    }
    if (strlen($start_location) < 2) {
        throw new Exception("Start location must be at least 2 characters long");
    }
    if (strlen($end_location) < 2) {
        throw new Exception("End location must be at least 2 characters long");
    }

    // Check if route name already exists
    $stmt = $conn->prepare("SELECT route_id FROM routes WHERE route_name = ?");
    $stmt->execute([$route_name]);
    if ($stmt->fetch()) {
        throw new Exception("Route name already exists");
    }

    // Insert new route
    $stmt = $conn->prepare("INSERT INTO routes (route_name, start_location, end_location, description, created_at) 
        VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)");
    
    $result = $stmt->execute([
        $route_name,
        $start_location,
        $end_location,
        $description
    ]);

    if (!$result) {
        throw new Exception("Failed to add route");
    }

    header('Location: manage_routes.php?success=' . urlencode('Route added successfully'));
    exit();

} catch(Exception $e) {
    header('Location: manage_routes.php?error=' . urlencode($e->getMessage()));
    exit();
} 