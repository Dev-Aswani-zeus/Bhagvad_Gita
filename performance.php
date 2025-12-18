<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["error" => "User not logged in"]));
}

$user_id = $_SESSION['user_id'];

// Fetch user quiz performance
$stmt = $conn->prepare("
    SELECT 
        SUM(correct_answers) AS total_correct,
        SUM(incorrect_answers) AS total_incorrect,
        SUM(score) AS total_score,
        SUM(time_spent) AS total_time,
        MAX(last_active) AS last_active
    FROM quiz_attempts
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Calculate total questions attempted
$total_questions = ($result["total_correct"] ?? 0) + ($result["total_incorrect"] ?? 0);

// Calculate accuracy
$accuracy = $total_questions > 0 ? round(($result["total_correct"] / $total_questions) * 100, 2) . "%" : "0%";

// Format time spent
$total_time = gmdate("H:i:s", $result["total_time"] ?? 0);

// Return JSON response
echo json_encode([
    "total_correct" => $result["total_correct"] ?? 0,
    "total_incorrect" => $result["total_incorrect"] ?? 0,
    "total_score" => $result["total_score"] ?? 0,
    "total_questions" => $total_questions,
    "accuracy" => $accuracy,
    "total_time_spent" => $total_time,
    "last_active" => $result["last_active"] ?? "N/A"
]);
?>

