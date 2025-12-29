<?php
// Database connection
$host = "localhost";
$dbname = "e_event";
$username = "root";
$password = "0922";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['idnumber'])) {
    $idnumber = $_GET['idnumber'];

    // Retrieve student's information
    $sql = "SELECT idnumber, fullname, course, yr, section, department FROM student_acc WHERE idnumber = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $idnumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(null); // Student not found
    }

    $stmt->close();
}

$conn->close();
?>
