<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['attempt_id'])) {
    die("Quiz session not found.");
}

$attempt_id = $_SESSION['attempt_id'];
$end_time = date("Y-m-d H:i:s");

// Fetch quiz data
$stmt = $conn->prepare("SELECT start_time, total_questions, correct_answers FROM quiz_attempts WHERE id = ?");
$stmt->bind_param("i", $attempt_id);
$stmt->execute();
$stmt->bind_result($start_time, $total_questions, $correct_answers);
$stmt->fetch();
$stmt->close();

if (!$start_time) {
    die("Quiz attempt not found.");
}

// Calculate duration and score
$duration = strtotime($end_time) - strtotime($start_time);
$score_percentage = ($total_questions > 0) ? ($correct_answers / $total_questions) * 100 : 0;

// Update quiz attempt with final results
$stmt = $conn->prepare("UPDATE quiz_attempts SET end_time = ?, duration = ?, score_percentage = ? WHERE id = ?");
$stmt->bind_param("sidi", $end_time, $duration, $score_percentage, $attempt_id);
$stmt->execute();
$stmt->close();

// Unset attempt session
unset($_SESSION['attempt_id']);

echo "Quiz finished! You took $duration seconds. Score: $score_percentage%";
?>
