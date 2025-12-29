<?php
require_once('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stud_id = $_POST['stud_id'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $campus = $_POST['campus'];
    $number = $_POST['number'];

    $sql = "UPDATE stud_info SET 
            name = ?, 
            course = ?, 
            year_level = ?, 
            section = ?,
            department = ?,
            campus =?,
            number = ?
            WHERE stud_id = ?";

    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$name, $course, $year, $section, $department, $campus, $number, $stud_id])) {
        echo json_encode(['status' => 'success', 'message' => 'Student Updated Successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating student']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>