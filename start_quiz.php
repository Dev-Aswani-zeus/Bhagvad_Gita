<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to start a quiz.");
}

$user_id = $_SESSION['user_id']; 
$quiz_id = $_POST['quiz_id']; 
$start_time = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO quiz_attempts (user_id, quiz_id, start_time, last_active) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $user_id, $quiz_id, $start_time, $start_time);
$stmt->execute();
$attempt_id = $stmt->insert_id;
$stmt->close();

$_SESSION['attempt_id'] = $attempt_id; 

echo "Quiz started!";
?>
