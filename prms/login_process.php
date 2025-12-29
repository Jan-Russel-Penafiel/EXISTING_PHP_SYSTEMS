<?php
require_once 'config.php';

// Initialize response array
$response = array(
    'success' => false,
    'message' => '',
    'redirect' => ''
);

try {
    // Check if the request is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Please use POST method.");
    }

    // Get and validate input
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        throw new Exception("Please fill in all fields.");
    }

    // Sanitize input
    $username = mysqli_real_escape_string($conn, $username);

    // Query to check user credentials
    $query = "SELECT user_id, username, password, user_type, email FROM users WHERE username = ?";
    
    if (!($stmt = mysqli_prepare($conn, $query))) {
        throw new Exception("Database error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error executing query: " . mysqli_stmt_error($stmt));
    }

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new Exception("Error retrieving results: " . mysqli_error($conn));
    }

    if ($user = mysqli_fetch_assoc($result)) {
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Start session if not already started
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['logged_in'] = true;

            // Update last login time
            $update_query = "UPDATE users SET last_login = NOW() WHERE user_id = ?";
            if ($update_stmt = mysqli_prepare($conn, $update_query)) {
                mysqli_stmt_bind_param($update_stmt, "i", $user['user_id']);
                if (!mysqli_stmt_execute($update_stmt)) {
                    error_log("Failed to update last login time: " . mysqli_stmt_error($update_stmt));
                }
                mysqli_stmt_close($update_stmt);
            }

            $response['success'] = true;
            $response['message'] = "Login successful! Welcome back, " . htmlspecialchars($user['username']);
            $response['redirect'] = $user['user_type'] === 'landlord' ? 'landlord/dashboard.php' : 'tenant/dashboard.php';
        } else {
            throw new Exception("Invalid username or password.");
        }
    } else {
        throw new Exception("Invalid username or password.");
    }

    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    error_log("Login Error: " . $e->getMessage());
} finally {
    // Close database connection
    if (isset($conn)) {
        mysqli_close($conn);
    }

    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>