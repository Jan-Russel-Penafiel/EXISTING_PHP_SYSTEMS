<?php
// accounts.php

// Database connection
$host = 'localhost';
$db = 'sgrs'; // Replace with your database name
$user = 'root'; // Replace with your database username
$pass = '0922'; // Replace with your database password

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle account deletion
if (isset($_GET['delete_num'])) { // Ensure the parameter matches the query string
    $delete_num = intval($_GET['delete_num']); // Use the correct variable name
    $stmt = $conn->prepare("DELETE FROM teacher WHERE num = ?");
    $stmt->bind_param("i", $delete_num);

    if ($stmt->execute()) {
        $success = "Account deleted successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch all accounts
$sql = "SELECT num, username FROM teacher";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Accounts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f9;
        }
        .container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }
        th {
            background-color: #f8f9fa;
        }
        .actions a {
            text-decoration: none;
            color: #fff;
            background-color: #dc3545;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .actions a:hover {
            background-color: #c82333;
        }
        .success, .error {
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #ff0000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Teacher Accounts</h2>
        <?php if (isset($success)): ?>
            <div class="success"> <?php echo htmlspecialchars($success); ?> </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="error"> <?php echo htmlspecialchars($error); ?> </div>
        <?php endif; ?>

        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['num']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td class="actions">
                                <a href="accounts.php?delete_num=<?php echo $row['num']; ?>" onclick="return confirm('Are you sure you want to delete this account?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No accounts found.</p>
        <?php endif; ?>

        <?php $conn->close(); ?>
    </div>
</body>
</html>
