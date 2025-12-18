<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view results.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT quiz_id, start_time, end_time, duration, total_questions, correct_answers, incorrect_answers, score_percentage, last_active FROM quiz_attempts WHERE user_id = ? ORDER BY start_time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Your Quiz Performance</h2>";
echo "<table border='1'>
<tr>
<th>Quiz ID</th>
<th>Start Time</th>
<th>End Time</th>
<th>Duration (seconds)</th>
<th>Total Questions</th>
<th>Correct Answers</th>
<th>Incorrect Answers</th>
<th>Score (%)</th>
<th>Last Active</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['quiz_id']}</td>
    <td>{$row['start_time']}</td>
    <td>{$row['end_time']}</td>
    <td>{$row['duration']}</td>
    <td>{$row['total_questions']}</td>
    <td>{$row['correct_answers']}</td>
    <td>{$row['incorrect_answers']}</td>
    <td>{$row['score_percentage']}</td>
    <td>{$row['last_active']}</td>
    </tr>";
}

echo "</table>";

$stmt->close();
?>
