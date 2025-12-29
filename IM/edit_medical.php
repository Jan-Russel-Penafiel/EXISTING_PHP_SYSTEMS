<?php
// Include database connection file
include('database_connection.php');

// Get the record ID from the URL (GET method)
$recordId = isset($_GET['Num']) ? intval($_GET['Num']) : 0;

if ($recordId == 0) {
    // Redirect if no valid record ID is provided
    header('Location: display_medical.php');
    exit();
}

// Fetch the record from the database
$sql = "SELECT mh.Num, mh.height, mh.weight, mh.heartrate, mh.bloodpressure, mh.temperature, mh.year, 
               pi.FirstName, pi.LastName, pi.IDnumber, pi.Age, pi.Course, pi.Yr, pi.Section
        FROM medical_history mh 
        JOIN personal_info pi ON mh.Num = pi.Num 
        WHERE mh.Num = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recordId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // Debugging line to check if record is found
    echo "No records found for ID: " . $recordId; 
    header('Location: display_medical.php');
    exit();
}

// Fetch data into an associative array
$record = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the updated values from the form
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $heartrate = $_POST['heartrate'];
    $bloodpressure = $_POST['bloodpressure'];
    $temperature = $_POST['temperature'];
    
    // Update the record in the database
    $updateSql = "UPDATE medical_history 
                  SET height = ?, weight = ?, heartrate = ?, bloodpressure = ?, temperature = ? 
                  WHERE Num = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ddddsi", $height, $weight, $heartrate, $bloodpressure, $temperature, $recordId);

    if ($updateStmt->execute()) {
        // Redirect to the dashboard or a success page after update
        header('Location: display_medical.php?status=success');
        exit();
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medical Record</title>
    <style>
    body {
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: 100% 100%;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
        }
        .form-container {
            background-color: lightblue; /* White background for the form */
            border-radius: 10px; /* Slightly increased border radius */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
            padding: 30px; /* Increased padding */
            max-width: 600px;
            margin: 0px auto; /* Centered the form with margin */
        }
        h1 {
            text-align: center; /* Centered the title */
            color: #4a4a4a; /* Darker color for the heading */
            margin-bottom: 20px; /* Added space below the heading */
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px; /* Increased padding for inputs */
            margin: 12px 0; /* Increased margin for better spacing */
            box-sizing: border-box;
            border: 1px solid #ccc; /* Border color */
            border-radius: 5px; /* Rounded edges */
            transition: border-color 0.3s; /* Smooth transition on focus */
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #66afe9; /* Blue border on focus */
            outline: none; /* Remove default outline */
        }
        input[type="submit"] {
            background-color: #5cb85c; /* Bootstrap success color */
            color: white;
            padding: 12px 20px; /* Increased padding for button */
            border: none;
            border-radius: 5px; /* Rounded edges */
            cursor: pointer;
            font-size: 16px; /* Increased font size */
            width: 100%; /* Full width button */
            transition: background-color 0.3s; /* Smooth transition on hover */
        }
        input[type="submit"]:hover {
            background-color: #4cae4c; /* Darker green on hover */
        }
        .error-message {
            color: red; /* Error message color */
            text-align: center; /* Center error messages */
            margin-top: 20px; /* Space above error messages */
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Medical Record for <?php echo htmlspecialchars($record['FirstName'] . ' ' . $record['LastName']); ?></h1>
        <?php if (isset($error)): ?>
            <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST">
            <label for="height">Height (cm):</label>
            <input type="number" step="0.01" name="height" id="height" value="<?php echo htmlspecialchars($record['height']); ?>" required>

            <label for="weight">Weight (kg):</label>
            <input type="number" step="0.01" name="weight" id="weight" value="<?php echo htmlspecialchars($record['weight']); ?>" required>

            <label for="heartrate">Heart Rate (bpm):</label>
            <input type="number" name="heartrate" id="heartrate" value="<?php echo htmlspecialchars($record['heartrate']); ?>" required>

            <label for="bloodpressure">Blood Pressure (mmHg):</label>
            <input type="text" name="bloodpressure" id="bloodpressure" value="<?php echo htmlspecialchars($record['bloodpressure']); ?>" required>

            <label for="temperature">Temperature (°C):</label>
            <input type="number" step="0.01" name="temperature" id="temperature" value="<?php echo htmlspecialchars($record['temperature']); ?>" required>

            <input type="submit" value="Update Record">
        </form>
    </div>
</body>
</html>
