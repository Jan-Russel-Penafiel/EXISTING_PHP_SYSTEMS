<?php
session_start();
include("database_connection.php");

$faculty = [
    'Num' => ' ',
    'Temperature' => ' ',
    'BloodPressure' => ' ',
    'HeartRate' => ' ',
    'BloodSugar' => ' '
];

if (isset($_GET['Num'])) {
    $num = mysqli_real_escape_string($conn, $_GET['Num']);
    $query = "SELECT * FROM faculty WHERE Num = '$num'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $faculty = mysqli_fetch_assoc($result);
    } else {
        echo "Faculty record not found.";
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize each input field
    $temperature = isset($_POST['Temperature']) && $_POST['Temperature'] !== '' ? mysqli_real_escape_string($conn, $_POST['Temperature']) : ' ';
    $bloodPressure = isset($_POST['BloodPressure']) && $_POST['BloodPressure'] !== '' ? mysqli_real_escape_string($conn, $_POST['BloodPressure']) : ' ';
    $heartRate = isset($_POST['HeartRate']) && $_POST['HeartRate'] !== '' ? mysqli_real_escape_string($conn, $_POST['HeartRate']) : ' ';
    $bloodSugar = isset($_POST['BloodSugar']) && $_POST['BloodSugar'] !== '' ? mysqli_real_escape_string($conn, $_POST['BloodSugar']) : ' ';
    $num = mysqli_real_escape_string($conn, $_POST['Num']); 

    // If BloodPressure is blank, set both systolic and diastolic as blank
    list($systolic, $diastolic) = $bloodPressure !== ' ' ? explode('/', $bloodPressure) : [' ', ' '];

    $sql = "UPDATE faculty SET 
            Temperature = '$temperature', 
            BloodPressure = '$bloodPressure', 
            HeartRate = '$heartRate', 
            BloodSugar = '$bloodSugar' 
            WHERE Num = '$num'";

    if (mysqli_query($conn, $sql)) {
        // Redirect with alerts if temperature or blood pressure exceeds limits
        if (($temperature > 38 || $systolic > 140 || $diastolic > 90) && $bloodPressure !== ' ') {
            header("Location: alert_faculty.php?temp=$temperature&systolic=$systolic&diastolic=$diastolic");
            exit();
        }
        header("Location: display_faculty.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Record Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 17px;
            background-image: url('image.jpeg');
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            max-width: 550px;
            width: 90%;
            background-color: rgba(173, 216, 230, 0.8); /* Light blue background with transparency */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 27px;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #444;
        }

        input[type="text"],
        input[type="number"],
        button {
            width: 95%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
        }

        button {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            max-width: 550px;
            width: 100%;

        }

        button:hover {
            background-color: #218838;
        }

        #backButton {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
            margin: 0 0 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 35px;
        }

        #backButton:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        #backButton:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Responsive styling */
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a id="backButton" href="display_faculty.php">Back</a>
        <h1>ADD&UPD PERSONNEL RECORDS</h1>
       
        <form method="POST" action="insert_faculty.php">
    <input type="hidden" name="Num" value="<?php echo htmlspecialchars($faculty['Num']); ?>">
    
    <label for="Temperature">Temperature (°C):</label>
    <input type="number" id="Temperature" name="Temperature" step="0.1" required placeholder="e.g., 36.5" value="<?php echo !empty($faculty['Temperature']) ? htmlspecialchars($faculty['Temperature']) : ''; ?>">

    <label for="BloodPressure">Blood Pressure (Systolic/Diastolic):</label>
    <input type="text" id="BloodPressure" name="BloodPressure" required placeholder="e.g., 120/80" value="<?php echo !empty($faculty['BloodPressure']) ? htmlspecialchars($faculty['BloodPressure']) : ''; ?>">

    <label for="HeartRate">Heart Rate (bpm):</label>
    <input type="number" id="HeartRate" name="HeartRate" required placeholder="e.g., 72" value="<?php echo !empty($faculty['HeartRate']) ? htmlspecialchars($faculty['HeartRate']) : ''; ?>">

    <label for="BloodSugar">Blood Sugar (mg/dL):</label>
    <input type="number" id="BloodSugar" name="BloodSugar" required placeholder="e.g., 90" value="<?php echo !empty($faculty['BloodSugar']) ? htmlspecialchars($faculty['BloodSugar']) : ''; ?>">

    <button type="submit">Update Faculty Record</button>
</form>


    </div>
</body>
</html>
