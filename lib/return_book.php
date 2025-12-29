<?php
session_start();
require_once 'config.php';

// Add error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: users_login.php");
    exit;
}

// Check if borrow_id is provided
if (!isset($_POST['borrow_id'])) {
    $_SESSION['error_message'] = "No borrow ID provided";
    header("Location: user_dashboard.php");
    exit;
}

try {
    // Begin transaction
    $pdo->beginTransaction();

    // Get the borrow record and add error checking
    $stmt = $pdo->prepare("SELECT book_id, return_date FROM borrow_records WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['borrow_id'], $_SESSION['user_id']]);
    $borrow = $stmt->fetch();

    if (!$borrow) {
        throw new Exception("Borrow record not found");
    }

    // Check if record exists and hasn't been returned
    if ($borrow && !$borrow['return_date']) {
        // Calculate late fee if needed (simple example)
        $late_fee = 0;
        
        // Update the borrow record with error checking
        $stmt = $pdo->prepare("
            UPDATE borrow_records 
            SET return_date = CURRENT_TIMESTAMP,
                late_fee = ?
            WHERE id = ?
        ");
        
        $success = $stmt->execute([$late_fee, $_POST['borrow_id']]);
        if (!$success) {
            throw new Exception("Failed to update borrow record");
        }

        $pdo->commit();
        $_SESSION['success_message'] = "Book returned successfully!";
    } else {
        throw new Exception("Book has already been returned");
    }
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error_message'] = "Error returning book: " . $e->getMessage();
    
    // Log the error for debugging
    error_log("Return book error: " . $e->getMessage());
}

header("Location: user_dashboard.php");
exit;
?> 