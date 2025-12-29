<?php
// Database connection
$host = "localhost"; // Change if necessary
$dbname = "sytem1"; // Replace with your database name
$user = "root"; // Replace with your database username
$password = "0922"; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if the form is submitted and the necessary data is available
if (isset($_POST['status']) && isset($_POST['schedule_id'])) {
    $status = $_POST['status'];
    $schedule_id = $_POST['schedule_id'];

    // Prepare the SQL query to update the status
    $query = "UPDATE employee_schedules SET status = :status WHERE id = :schedule_id";
    $stmt = $pdo->prepare($query);

    // Bind parameters
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':schedule_id', $schedule_id);

    // Execute the update query
    if ($stmt->execute()) {
        // Redirect to the same page with a success message
        header("Location: display_inout.php?status=success");
        exit();
    } else {
        // If the update fails, show an error
        header("Location: display_inout.php?status=error");
        exit();
    }
} else {
    // If the necessary data isn't available, redirect with an error
    header("Location: display_inout.php?status=error");
    exit();
}
?>
