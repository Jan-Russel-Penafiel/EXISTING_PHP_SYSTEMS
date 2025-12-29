<?php
include("database_connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize input data
    $lastName = mysqli_real_escape_string($conn, $_POST['LastName']);
    $firstName = mysqli_real_escape_string($conn, $_POST['FirstName']);
    $middleInitial = mysqli_real_escape_string($conn, $_POST['MiddleInitial']);
    $idNumber = mysqli_real_escape_string($conn, $_POST['IDNumber']);
    $mobileNumber = mysqli_real_escape_string($conn, $_POST['MobileNumber']);
    $sex = mysqli_real_escape_string($conn, $_POST['Sex']);
    $age = mysqli_real_escape_string($conn, $_POST['Age']);
    $religion = mysqli_real_escape_string($conn, $_POST['Religion']);
    $region = mysqli_real_escape_string($conn, $_POST['Region']);
    $courseCurriculum = mysqli_real_escape_string($conn, $_POST['Course_Curriculum']);
    $remarks = mysqli_real_escape_string($conn, $_POST['Remarks']);

    // Insert data into the database
    $query = "INSERT INTO bsit (LastName, FirstName, MiddleInitial, IDNumber, MobileNumber, Sex, Age, Religion, Region, Course_Curriculum, Remarks) 
              VALUES ('$lastName', '$firstName', '$middleInitial', '$idNumber', '$mobileNumber', '$sex', '$age', '$religion', '$region', '$courseCurriculum', '$remarks')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Record inserted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . mysqli_error($conn)]);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Data</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e9eff1, #c3cfe2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 140vh; /* Change to 100vh for better centering */
            margin: 0;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 20px;
        }
        .center {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 500px;
            width: 100%;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input[type="text"], input[type="number"] {
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
            outline: none;
        }
        button[type="submit"] {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button[type="submit"]:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
        .btn:disabled {
            background-color: #999;
            cursor: not-allowed;
        }
    </style>

<script>
    function insertRecord(event) {
        event.preventDefault();

        const formData = $('#insertForm').serialize(); // Serialize form data for AJAX

        $.ajax({
            url: 'save.php', // Make sure this points to your save.php
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === "success") {
                    alert("Record inserted successfully.");
                    window.location.href = response.redirect; // Redirect to index.php
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                alert("An error occurred: " + error);
            }
        });
    }
</script>

</head>
<body>

<div class="container">
    <div class="center">
        <h2>Add New Student</h2>
        <form id="insertForm" onsubmit="insertRecord(event)">
            <input type="text" name="LastName" placeholder="Last Name" required>
            <input type="text" name="FirstName" placeholder="First Name" required>
            <input type="text" name="MiddleInitial" placeholder="Middle Initial">
            <input type="text" name="IDNumber" placeholder="ID Number" required>
            <input type="text" name="MobileNumber" placeholder="Mobile Number" required>
            <input type="text" name="Sex" placeholder="Sex" required>
            <input type="number" name="Age" placeholder="Age" required>
            <input type="text" name="Religion" placeholder="Religion">
            <input type="text" name="Region" placeholder="Region">
            <input type="text" name="Course_Curriculum" placeholder="Course Curriculum">
            <input type="text" name="Remarks" placeholder="Remarks">
            <button type="submit" class="btn">Add Student</button>
        </form>
    </div>
</div>

</body>
</html>