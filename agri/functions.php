<?php
// Common functions can be defined here

function connectDatabase() {
    
    $conn = new mysqli('localhost', 'root', '0922', 'agriculture');
    return $conn;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Add more common functions as needed
?>
