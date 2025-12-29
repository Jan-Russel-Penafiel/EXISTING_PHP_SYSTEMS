<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '0922', 'hotel_management');

// Create staff table if it doesn't exist
$createTableQuery = "CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    position VARCHAR(100) NOT NULL,
    contact VARCHAR(100) NOT NULL
)";
$conn->query($createTableQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO staff (name, position, contact) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $position, $contact);
    $stmt->execute();
    echo "Staff member added successfully.";
}

// Fetch staff members
$result = $conn->query("SELECT * FROM staff");

// Define available positions
$positions = ['Housekeeper', 'Manager', 'Receptionist', 'Maintenance', 'Cleaner'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Staff</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Manage Staff</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="form-group">
            <label for="position">Position:</label>
            <select class="form-control" name="position" required>
                <option value="">Select Position</option>
                <?php foreach ($positions as $pos): ?>
                    <option value="<?php echo $pos; ?>"><?php echo $pos; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="contact">Contact:</label>
            <input type="text" class="form-control" name="contact" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Staff</button>
    </form>

    <h3>Staff List</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['position']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>