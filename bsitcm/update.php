<?php
include("database_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['Num'];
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

    $query = "UPDATE bsit SET 
                Num = '$num',
                LastName = '$lastName',
                FirstName = '$firstName',
                MiddleInitial = '$middleInitial',
                IDNumber = '$idNumber',
                MobileNumber = '$mobileNumber',
                Sex = '$sex',
                Age = '$age',
                Religion = '$religion',
                Region = '$region',
                Course_Curriculum = '$courseCurriculum',
                Remarks = '$remarks'
              WHERE Num = $num";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Record updated successfully.'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Error updating record: ".mysqli_error($conn)."');</script>";
    }

    mysqli_close($conn);
}
?>

