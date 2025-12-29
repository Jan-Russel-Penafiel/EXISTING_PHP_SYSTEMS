<?php
// update_grades.php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the JSON input
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['student_id']) || !isset($data['attendance']) || !isset($data['quiz']) || !isset($data['assignment']) || !isset($data['exam']) || !isset($data['final_score'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $student_id = $data['student_id'];
    $attendance = $data['attendance'];
    $quiz = $data['quiz'];
    $assignment = $data['assignment'];
    $exam = $data['exam'];
    $final_score = $data['final_score'];

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "0922";
    $dbname = "sgrs";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    // Prepare and execute the update query
    $stmt = $conn->prepare("UPDATE lesson_plan SET attendance = ?, quiz = ?, assignment = ?, exam = ?, final_score = ? WHERE id = ?");
    $stmt->bind_param("dddddi", $attendance, $quiz, $assignment, $exam, $final_score, $student_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Grades updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update grades']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
