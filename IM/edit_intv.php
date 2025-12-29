<?php
session_start();
include("database_connection.php");

// Initialize variables
$Num = '';
$WhatYouDo = '';
$ExistingDisease = '';
$FamilyHistory = '';
$Allergies = '';

// Check if 'Num' is set in the URL and is numeric
$Num = filter_input(INPUT_GET, 'Num', FILTER_VALIDATE_INT); // More secure way to get the 'Num' parameter

if ($Num) {
    // Use prepared statements to avoid SQL injection
    $query = "SELECT * FROM intv WHERE Num = ?";
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $Num); // Bind the integer 'Num'
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $WhatYouDo = $row['what_you_do'];
            $ExistingDisease = $row['what_is_your_existing_desease'];
            $FamilyHistory = $row['have_you_a_family_history_desease'];
            $Allergies = $row['have_you_a_allergy'];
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
    <title>Edit Consultation Record</title>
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

        input[type="text"], input[type="submit"], input[type="button"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: white;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        input[type="button"] {
            background-color: #007bff; /* Blue */
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="button"]:hover {
            background-color: #0056b3; /* Darker blue */
        }

        /* Responsive styling */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            input[type="text"], input[type="submit"], input[type="button"] {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Consultation Record</h2>
        <form action="update_intv.php" method="post">
            <input type="hidden" name="Num" value="<?php echo htmlspecialchars($Num); ?>"> <!-- Pass ID via POST -->

            <label for="what_you_do">What You Do:</label>
            <input type="text" name="what_you_do" id="what_you_do" value="<?php echo htmlspecialchars($WhatYouDo); ?>" placeholder="e.g., Walking, Exercise, Eating" required>

            <label for="what_is_your_existing_desease">Existing Disease:</label>
            <input type="text" name="what_is_your_existing_desease" id="what_is_your_existing_desease" value="<?php echo htmlspecialchars($ExistingDisease); ?>" placeholder="e.g., Diabetes, Hypertension" required>

            <label for="have_you_a_family_history_desease">Family History of Disease:</label>
            <input type="text" name="have_you_a_family_history_desease" id="have_you_a_family_history_desease" value="<?php echo htmlspecialchars($FamilyHistory); ?>" placeholder="e.g., Heart Disease, Cancer">

            <label for="have_you_a_allergy">Allergies:</label>
            <input type="text" name="have_you_a_allergy" id="have_you_a_allergy" value="<?php echo htmlspecialchars($Allergies); ?>" placeholder="e.g., Penicillin, Nuts">

            <input type="submit" value="Update Record">
           
        </form>
    </div>
</body>
</html>
