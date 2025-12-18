<?php
// Allow cross-origin requests from any domain
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json");
include "db_connect.php"; // Ensure this file connects to your database

// Get chapter from URL
$chapter = isset($_GET['chapter']) ? intval($_GET['chapter']) : 1;

// Fetch 10 quiz questions for the chapter
$sql = "SELECT * FROM quiz_questions WHERE chapter = ? ORDER BY id ASC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $chapter);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}

// Output JSON response
echo json_encode($questions, JSON_PRETTY_PRINT);
$conn->close();
?>
