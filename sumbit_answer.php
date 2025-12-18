<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["error" => "User not logged in"]));
}

$user_id = $_SESSION['user_id'];
$correct_answers = $_POST['correct_answers'] ?? 0;
$incorrect_answers = $_POST['incorrect_answers'] ?? 0;
$score = $_POST['score'] ?? 0;
$time_spent = $_POST['time_spent'] ?? 0; // Time in seconds

$stmt = $conn->prepare("
    INSERT INTO quiz_attempts (user_id, correct_answers, incorrect_answers, score, time_spent) 
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("iiiii", $user_id, $correct_answers, $incorrect_answers, $score, $time_spent);

if ($stmt->execute()) {
    echo json_encode(["success" => "Quiz result saved"]);
} else {
    echo json_encode(["error" => "Failed to save quiz result"]);
}

$stmt->close();
$conn->close();
?>
