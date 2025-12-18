<?php
header("Content-Type: application/json");
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question_id = isset($_POST['question_id']) ? intval($_POST['question_id']) : 0;
    $user_answer = isset($_POST['answer']) ? strtoupper(trim($_POST['answer'])) : '';

    if ($question_id == 0 || empty($user_answer)) {
        echo json_encode(["error" => "Invalid input"]);
        exit;
    }

    // Fetch the correct answer from database
    $sql = "SELECT correct_option FROM quiz_questions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $correct_answer = strtoupper($row['correct_option']);
        $is_correct = ($correct_answer === $user_answer);
        
        echo json_encode([
            "correct" => $is_correct,
            "correct_answer" => $correct_answer
        ]);
    } else {
        echo json_encode(["error" => "Invalid Question ID"]);
    }

    $stmt->close();
    $conn->close();
}
?>
