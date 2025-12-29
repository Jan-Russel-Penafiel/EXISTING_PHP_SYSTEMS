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
        echo json_encode(["status" => "success", "redirect" => "index.php"]); // Send redirect URL
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . mysqli_error($conn)]);
    }

    mysqli_close($conn);
}
?>
