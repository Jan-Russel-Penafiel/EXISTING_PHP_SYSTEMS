<?php
session_start();

// Initialize users array in session if it doesn't exist
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

// Function to add or update user
function saveUser($userId, $userName) {
    if ($userId) {
        // Update existing user
        foreach ($_SESSION['users'] as &$user) {
            if ($user['id'] == $userId) {
                $user['name'] = $userName;
                return;
            }
        }
    } else {
        // Create a new user
        $newId = count($_SESSION['users']) + 1; // Simple ID generation
        $_SESSION['users'][] = ['id' => $newId, 'name' => $userName];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = isset($_POST['id']) ? intval($_POST['id']) : null;
    $userName = trim($_POST['name']);

    // Basic error handling
    if (empty($userName)) {
        // Redirect or display an error message
        echo "Error: User name cannot be empty.";
        exit;
    }

    saveUser($userId, $userName);
    
    // Redirect to the same page to refresh the list
    header("Location: index.php"); // Change to your main file if different
    exit;
}
?>
