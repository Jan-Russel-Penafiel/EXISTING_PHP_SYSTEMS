<?php
// Database connection variables
$host = "localhost";  // Change this to your database host
$dbname = "e_event";  // Change this to your database name
$username = "root";   // Change this to your database username
$password = "0922";   // Change this to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $screening = $_POST['screening'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO screening (screening, date, time, venue) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $screening, $date, $time, $venue);

    // Execute the query
    if ($stmt->execute()) {
        echo "New screening event added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Screening</title>
    <link rel="stylesheet" href="styles.css"> <!-- External CSS File -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background-color: #5cb85c;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            font-size: 16px;
        }
        input[type="text"], input[type="date"], input[type="time"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            align-self: center;
        }
        .btn:hover {
            background-color: #45a049;
        }
        select {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
            background-color: white;
        }
    </style>
</head>
<body>

    <header>
        Insert Screening Event
    </header>

    <div class="container">
        <h2>Enter New Screening Details</h2>
        <form method="POST" action="insert_screening.php">
            <label for="screening">Screening Event</label>
            <select id="screening" name="screening" required>
                <option value="">Select an event</option>
                <option value="Mass Dance">Mass Dance</option>
                <option value="Mr. Instramurals">Mr. Instramurals</option>
                <option value="Ms. Instramurals">Ms. Instramurals</option>
                <option value="Vocalist">Vocalist</option>
                <option value="Singers">Singers</option>
            </select>

            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Time</label>
            <input type="time" id="time" name="time" required>

            <label for="venue">Venue</label>
            <input type="text" id="venue" name="venue" required>

            <button type="submit" class="btn">Add Screening</button>
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>

</body>
</html>
