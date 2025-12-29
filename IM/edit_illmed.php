<?php
session_start();
include("database_connection.php");

// Initialize variables
$Num = '';
$illName = '';
$medName = '';
$temperature = '';
$bloodPressure = '';
$appointmentDate = '';

// Check if 'Num' is set in the URL and is numeric
$Num = filter_input(INPUT_GET, 'Num', FILTER_VALIDATE_INT); // More secure way to get the 'Num' parameter

if ($Num) {
    // Use prepared statements to avoid SQL injection
    $query = "SELECT * FROM Illmed WHERE Num = ?";
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $Num); // Bind the integer 'Num'
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $illName = $row['IllName'];
            $medName = $row['MedName'];
            $temperature = $row['Temperature'];
            $bloodPressure = $row['BloodPressure'];
            $appointmentDate = $row['Appointment_Date'];
        } else {
            echo "<p>No record found for the given ID.</p>";
            exit;
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "<p>Error preparing the database query.</p>";
        exit;
    }
} else {
    echo "<p>Invalid request. No valid 'Num' parameter provided.</p>";
    exit;
}



// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Illness/Medication Record</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 18px;
            background-color: lightblue;
            margin: 0;
            padding: 20px;
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: lightblue;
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

        select, input[type="text"], input[type="number"], button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: white;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        /* Responsive styling */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            select, input[type="text"], input[type="number"], button {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Treatments Record</h2>
        <form action="update_illmed.php" method="POST">
            <input type="hidden" name="Num" value="<?php echo htmlspecialchars($Num); ?>"> <!-- Pass ID via POST -->

            <label for="IllName">Illness Name:</label>
            <select name="IllName" id="IllName" required>
                <option value="">Select Illness</option>
                <option value="Flu" <?php echo ($illName == 'Flu') ? 'selected' : ''; ?>>Flu</option>
                <option value="Colds" <?php echo ($illName == 'Colds') ? 'selected' : ''; ?>>Colds</option>
                <option value="Headache" <?php echo ($illName == 'Headache') ? 'selected' : ''; ?>>Headache</option>
                <option value="Stomachache" <?php echo ($illName == 'Stomachache') ? 'selected' : ''; ?>>Stomachache</option>
                <option value="Allergy" <?php echo ($illName == 'Allergy') ? 'selected' : ''; ?>>Allergy</option>
                <option value="Chickenpox" <?php echo ($illName == 'Chickenpox') ? 'selected' : ''; ?>>Chickenpox</option>
                <option value="Diarrhea" <?php echo ($illName == 'Diarrhea') ? 'selected' : ''; ?>>Diarrhea</option>
                <option value="Sprain" <?php echo ($illName == 'Sprain') ? 'selected' : ''; ?>>Sprain</option>
            </select>

            <label for="MedName">Medication Name:</label>
            <select name="MedName" id="MedName" required>
                <option value="">Select Medication</option>
                <option value="Paracetamol" <?php echo ($medName == 'Paracetamol') ? 'selected' : ''; ?>>Paracetamol</option>
                <option value="Ibuprofen" <?php echo ($medName == 'Ibuprofen') ? 'selected' : ''; ?>>Ibuprofen</option>
                <option value="Antihistamine" <?php echo ($medName == 'Antihistamine') ? 'selected' : ''; ?>>Antihistamine</option>
                <option value="Loperamide" <?php echo ($medName == 'Loperamide') ? 'selected' : ''; ?>>Loperamide</option>
                <option value="Cough Syrup" <?php echo ($medName == 'Cough Syrup') ? 'selected' : ''; ?>>Cough Syrup</option>
                <option value="Calamine Lotion" <?php echo ($medName == 'Calamine Lotion') ? 'selected' : ''; ?>>Calamine Lotion</option>
                <option value="Electrolyte Solution" <?php echo ($medName == 'Electrolyte Solution') ? 'selected' : ''; ?>>Electrolyte Solution</option>
                <option value="Bandage" <?php echo ($medName == 'Bandage') ? 'selected' : ''; ?>>Bandage</option>
            </select>

            <label for="Temperature">Temperature (°C):</label>
            <input type="number" name="Temperature" id="Temperature" step="0.1" required value="<?php echo htmlspecialchars($temperature); ?>" placeholder="Enter Temperature">

            <label for="BloodPressure">Blood Pressure (Systolic/Diastolic):</label>
            <input type="text" name="BloodPressure" id="BloodPressure" placeholder="e.g., 120/80" required value="<?php echo htmlspecialchars($bloodPressure); ?>">

            <hr>

            <label for="AppointmentDate">Appointment Date:</label>
            <input type="datetime-local" name="AppointmentDate" id="Appointment_Date" value="<?php echo htmlspecialchars($appointmentDate); ?>" required>

            <button type="submit">Update Record</button>
        </form>
    </div>
</body>
</html>
