<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("database_connection.php");

    $lastName = $_POST['LastName'];
    $firstName = $_POST['FirstName'];
    $middleInitial = $_POST['MiddleInitial'];
    $idNumber = $_POST['IDNumber'];
    $mobileNumber = $_POST['MobileNumber'];
    $sex = $_POST['Sex'];
    $age = $_POST['Age'];
    $religion = $_POST['Religion'];
    $region = $_POST['Region'];
    $courseCurriculum = $_POST['Course_Curriculum'];
    $remarks = $_POST['Remarks'];

    // Start the transaction
    mysqli_begin_transaction($conn);

    try {
        // Insert the new student record
        $query = "INSERT INTO bsit (LastName, FirstName, MiddleInitial, IDNumber, MobileNumber, Sex, Age, Religion, Region, Course_Curriculum, Remarks) 
                  VALUES ('$lastName', '$firstName', '$middleInitial', '$idNumber', '$mobileNumber', '$sex', '$age', '$religion', '$region', '$courseCurriculum', '$remarks')";
        if (!mysqli_query($conn, $query)) {
            throw new Exception('Insert Error: ' . mysqli_error($conn));
        }

        // Update the NUM field to maintain descending order based on LastName
        $updateQuery = "SET @rank = (SELECT COUNT(*) FROM bsit);
                        UPDATE bsit
                        SET Num = (@rank := @rank - 1)
                        ORDER BY LastName DESC";
        if (!mysqli_query($conn, $updateQuery)) {
            throw new Exception('Update Error: ' . mysqli_error($conn));
        }

        // Commit the transaction
        mysqli_commit($conn);

        echo "<script>alert('Student added successfully.'); window.location.href = 'index.php';</script>";
    } catch (Exception $e) {
        // Rollback the transaction on error
        mysqli_rollback($conn);
        echo "<script>alert('Error adding student: " . $e->getMessage() . "'); window.location.href = 'insert.php';</script>";
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Insert Data</title>
    <style>
      body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f7f7f7;
}

h2 {
    text-align: center;
    margin-top: 20px;
    font-size: 24px;
    color: #333;
    text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
    animation: fadeInDown 1s ease;
}

form {
    width: 40%;
    margin: 20px auto;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    border-radius: 15px;
    animation: slideInLeft 1s ease;
}

label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
    color: #555;
}

input[type="text"] {
    width: calc(100% - 20px);
    padding: 10px;
    margin-bottom: 20px;
    box-sizing: border-box;
    border: 2px solid #ccc;
    border-radius: 5px;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus {
    border-color: #4CAF50;
}

input[type="submit"] {
    padding: 12px 24px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Animation Keyframes */
@keyframes fadeInDown {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    50% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    0% {
        opacity: 0;
        transform: translateX(-20px);
    }
    50% {
        opacity: 1;
        transform: translateX(0);
    }
}


    </style>
    <script>
        function disableButton(form) {
            var button = form.querySelector('input[type="submit"]');
            button.disabled = true;
            return true;
        }
    </script>
</head>
<body>

    
    <div align="center">
        <h2>Insert Data</h2>
        <form action="save.php" method="POST" onsubmit="return disableButton(this);">
            <div><label>Last Name:</label><input type="text" name="LastName" /></div>
            <div><label>FirstName:</label><input type="text" name="FirstName" /></div>
            <div><label>Middle Initial:</label><input type="text" name="MiddleInitial" /></div>
            <div><label>ID Number:</label><input type="text" name="IDNumber" /></div>
            <div><label>Mobile Number:</label><input type="text" name="MobileNumber" /></div>
            <div><label>Sex:</label><input type="text" name="Sex" /></div>
            <div><label>Age:</label><input type="text" name="Age" /></div>
            <div><label>Religion:</label><input type="text" name="Religion" /></div>
            <div><label>Region:</label><input type="text" name="Region" /></div>
            <div><label>Course Curriculum:</label><input type="text" name="Course_Curriculum" /></div>
            <div><label>Remarks:</label><input type="text" name="Remarks" /></div>
            <div><input type="submit" value="Insert" /></div>
        </form>
    </div>

   