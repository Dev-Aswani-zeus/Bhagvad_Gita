<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['attempt_id'])) {
    die("Quiz session not found.");
}

$attempt_id = $_SESSION['attempt_id'];
$last_active = date("Y-m-d H:i:s");

$stmt = $conn->prepare("UPDATE quiz_attempts SET last_active = ? WHERE id = ?");
$stmt->bind_param("si", $last_active, $attempt_id);
$stmt->execute();
$stmt->close();

echo "Activity updated!";
?>
