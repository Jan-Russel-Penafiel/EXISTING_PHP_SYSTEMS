<?php
include("database_connection.php");

// Insert Products

$a = $_POST['LastName'];
$b = $_POST['FirstName'];
$c = $_POST['MiddleInitial'];
$d = $_POST['IDNumber'];
$e = $_POST['MobileNumber'];
$f = $_POST['Sex'];
$g = $_POST['Age'];
$h = $_POST['Religion']; 
$i = $_POST['Region'];
$j = $_POST['Course_Curriculum'];
$k = $_POST['Remarks'];


$check_bsit_query = "SELECT * FROM bsit";
$check_bsit_result = mysqli_query($conn, $check_bsit_query);

if (mysqli_num_rows($check_bsit_result) > 0) {
    // Category exists, proceed with insertion
    $insert_qry = "INSERT INTO bsit (LastName,FirstName,MiddleInitial,IDNumber,
    MobileNumber,Sex,Age,Religion,Region,Course_Curriculum,Remarks) 
    values ('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k')";
    $insert_result = mysqli_query($conn, $insert_qry);

    if ($insert_result) {
        echo '<script type="text/javascript">alert("Product '.$c.' successfully saved!");document.location.href="index.php";</script>';
    } else {
        echo '<script type="text/javascript">alert("Product '.$c.' was failed to insert in the database!");document.location.href="insert.php";</script>';
    }
} else {

    echo '<script type="text/javascript">alert("unsuccessfuly saved");document.location.href="insert.php";</script>';
}
?>

