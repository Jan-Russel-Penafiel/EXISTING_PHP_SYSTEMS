<?php
include("database_connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize input data
    $id = mysqli_real_escape_string($conn, $_POST['Num']);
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

    // Update data in the database
    $query = "UPDATE bsit SET 
                LastName='$lastName', FirstName='$firstName', MiddleInitial='$middleInitial', 
                IDNumber='$idNumber', MobileNumber='$mobileNumber', Sex='$sex', Age='$age', 
                Religion='$religion', Region='$region', Course_Curriculum='$courseCurriculum', 
                Remarks='$remarks' 
              WHERE Num='$id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Record updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . mysqli_error($conn)]);
    }
    mysqli_close($conn);
    exit;
}

// Retrieve the student record for the provided ID (GET request)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM bsit WHERE Num = '$id'";
    $result = mysqli_query($conn, $query);
    $student = mysqli_fetch_assoc($result);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Styles for the edit form */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 125vh;
            margin: 0;
        }
        .center {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 500px;
            width: 100%;
        }
        h2 {
            text-align: center;
            color: #333;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        input[type="text"], input[type="number"] {
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s ease;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #4CAF50;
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
            margin-top: 10px;
        }
        button[type="submit"]:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="center">
    <h2>Edit Student</h2>
    <form id="editForm" onsubmit="updateRecord(event)">
        <input type="hidden" name="Num" value="<?= htmlspecialchars($student['Num']) ?>">
        <input type="text" name="LastName" placeholder="Last Name" value="<?= htmlspecialchars($student['LastName']) ?>" required>
        <input type="text" name="FirstName" placeholder="First Name" value="<?= htmlspecialchars($student['FirstName']) ?>" required>
        <input type="text" name="MiddleInitial" placeholder="Middle Initial" value="<?= htmlspecialchars($student['MiddleInitial']) ?>">
        <input type="text" name="IDNumber" placeholder="ID Number" value="<?= htmlspecialchars($student['IDNumber']) ?>" required>
        <input type="text" name="MobileNumber" placeholder="Mobile Number" value="<?= htmlspecialchars($student['MobileNumber']) ?>" required>
        <input type="text" name="Sex" placeholder="Sex" value="<?= htmlspecialchars($student['Sex']) ?>" required>
        <input type="number" name="Age" placeholder="Age" value="<?= htmlspecialchars($student['Age']) ?>" required>
        <input type="text" name="Religion" placeholder="Religion" value="<?= htmlspecialchars($student['Religion']) ?>">
        <input type="text" name="Region" placeholder="Region" value="<?= htmlspecialchars($student['Region']) ?>">
        <input type="text" name="Course_Curriculum" placeholder="Course Curriculum" value="<?= htmlspecialchars($student['Course_Curriculum']) ?>">
        <input type="text" name="Remarks" placeholder="Remarks" value="<?= htmlspecialchars($student['Remarks']) ?>">
        <button type="submit" class="btn">Update Student</button>
    </form>
</div>

<script>
    function updateRecord(event) {
        event.preventDefault();

        const formData = $('#editForm').serialize(); // Serialize form data for AJAX

        $.ajax({
            url: 'edit.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === "success") {
                    alert(response.message);
                    window.location.href = 'index.php'; // Redirect back to the main page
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
</body>
</html>
