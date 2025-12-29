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
