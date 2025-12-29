<?php
session_start();
include("database_connection.php");

// Retrieve the IDNumber from the URL if available
$idNumber = isset($_GET['IDNumber']) ? mysqli_real_escape_string($conn, $_GET['IDNumber']) : '';

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $num = mysqli_real_escape_string($conn, $_POST['Num']); // Added Num field
    $illName = mysqli_real_escape_string($conn, $_POST['IllName']);
    $medName = mysqli_real_escape_string($conn, $_POST['MedName']);
    $temperature = mysqli_real_escape_string($conn, $_POST['Temperature']);
    $bloodPressure = mysqli_real_escape_string($conn, $_POST['BloodPressure']);
    $appointmentDate = mysqli_real_escape_string($conn, $_POST['AppointmentDate']); // Corrected key here

    // Check if the IDNumber exists in personal_info table
    $result = mysqli_query($conn, "SELECT * FROM personal_info WHERE IDNumber='$idNumber'");
    if (mysqli_num_rows($result) == 0) {
        die("Error: IDNumber does not exist in personal_info table.");
    }

    // Split blood pressure into systolic and diastolic
    list($systolic, $diastolic) = explode('/', $bloodPressure);

    // Insert form data into the database
    $sql = "INSERT INTO illmed (Num, IllName, MedName, Temperature, BloodPressure, Appointment_Date, IDNumber) 
            VALUES ('$num', '$illName', '$medName', '$temperature', '$bloodPressure', '$appointmentDate', '$idNumber')"; // Include IDNumber in the insert query

    if (mysqli_query($conn, $sql)) {
        // Check for high fever or high blood pressure
        if ($temperature > 38 || $systolic > 140 || $diastolic > 90) {
            // Redirect to alert.php if condition is met
            header("Location: alert.php?temp=$temperature&systolic=$systolic&diastolic=$diastolic");
            exit();
        }

        // Renumber entries after insertion (if necessary)
        if (!mysqli_query($conn, "SET @num = 0;")) {
            echo "Error resetting num: " . mysqli_error($conn);
        }
        if (!mysqli_query($conn, "UPDATE illmed SET Num = (@num := @num + 1) ORDER BY Num ASC;")) {
            echo "Error renumbering entries: " . mysqli_error($conn);
        }

        // Redirect to display page
        header("Location: display_illmed.php?IDNumber=$idNumber"); // Include IDNumber in the redirect
        exit();
    } else {
        echo "Error inserting record: " . mysqli_error($conn);
    }

    mysqli_close($conn); // Close the database connection
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Treatment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
            font-size: 18px; /* Adjust to suit the design */
            margin: 0;
            padding: 20px;
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: cover; /* Adjust for full cover */
            background-attachment: fixed;
        }

        .container {
            max-width: 600px;
            margin: 0 auto; /* Center the container */
            padding: 20px;
            background-color: rgba(173, 216, 230, 0.8); /* Light blue background with transparency */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }

        select,
        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Fira Code', monospace;
            background-color: white;
        }

        select {
            -webkit-appearance: none; /* Remove default styling in Safari */
            -moz-appearance: none; /* Remove default styling in Firefox */
            appearance: none; /* Remove default styling in modern browsers */
            background-color: #f9f9f9; /* Light grey background for dropdown */
            border: 1px solid #ccc; /* Border styling */
            border-radius: 4px; /* Rounded corners */
            padding: 10px; /* Padding for better appearance */
            margin: 8px 0; /* Margin for spacing */
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="black" d="M7 10l5 5 5-5z"/></svg>') no-repeat right 10px center; /* Custom arrow */
            background-size: 12px; /* Size of the custom arrow */
            font-size: 16px; /* Font size for dropdown text */
            color: #333; /* Text color */
            cursor: pointer; /* Change cursor to pointer on hover */
        }

        select:focus {
            outline: none; /* Remove default outline on focus */
            border-color: #28a745; /* Change border color on focus */
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.5); /* Add shadow effect on focus */
            background-color: white;
        }

        button {
            background-color: #28a745; /* Green */
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838; /* Darker green */
        }

        /* Responsive styling */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            select, input[type="text"], input[type="number"], input[type="datetime-local"], button {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>ADD TREATMENT RECORDS</h2>
    <form method="POST" action="insert_illmed.php?IDNumber=<?php echo htmlspecialchars($idNumber); ?>"> <!-- Pass IDNumber in action URL -->
        <input type="hidden" name="Num" value="<?php echo isset($Num) ? htmlspecialchars($Num) : ''; ?>">
        <input type="hidden" name="IDNumber" value="<?php echo htmlspecialchars($idNumber); ?>"> <!-- Use the retrieved IDNumber -->

        <div class="form-group">
            <label for="IllName">Illness Name:</label>
            <select name="IllName" id="IllName" required>
                <option value="">Select Illness</option>
                <option value="Flu">1. Flu</option>
                <option value="Colds">2. Colds</option>
                <option value="Headache">3. Headache</option>
                <option value="Cough">4. Cough</option>
                <option value="Allergy">5. Allergy</option>
                <option value="Hyper Acidity">6. Hyper Acidity</option>
                <option value="Diarrhea">7. Diarrhea</option>
                <option value="Stomachache (Hypogastric)">8. Stomachache (Hypogastric)</option>
                <option value="">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="MedName">Medication Name:</label>
            <select name="MedName" id="MedName" required>
                <option value="">Select Medication</option>
                <option value="Paracetamol">1. Paracetamol</option>
                <option value="Ibuprofen">2. Ibuprofen</option>
                <option value="Mefenamic">3. Mefenamic</option>
                <option value="Lagundi">4. Lagundi</option>
                <option value="Ceterizine">5. Ceterizine</option>
                <option value="Antacid">6. Antacid</option>
                <option value="Loperamide">7. Loperamide</option>
                <option value="Warm Compress">8. Warm Compress</option>
            </select>
        </div>

        <div class="form-group">
            <label for="Temperature">Temperature:</label>
            <input type="number" name="Temperature" id="Temperature" step="0.1" required placeholder="Enter Temperature (°C)">
        </div>

        <div class="form-group">
            <label for="BloodPressure">Blood Pressure (Systolic/Diastolic):</label>
            <input type="text" name="BloodPressure" id="BloodPressure" placeholder="e.g., 120/80" required>
        </div>

        <div class="form-group">
            <label for="AppointmentDate">Appointment Date:</label>
            <input type="datetime-local" name="AppointmentDate" id="AppointmentDate" required>
        </div>

        <button type="submit" class="btn">Insert Record</button>
    </form>
</div>
</body>
</html>