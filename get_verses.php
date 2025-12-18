<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db_connect.php";  // Database connection

if (!isset($_GET['chapter']) || !isset($_GET['verse']) || !isset($_GET['language'])) {
    echo json_encode(["error" => "Missing parameters"]);
    exit();
}

$chapter = intval($_GET['chapter']);
$verse = intval($_GET['verse']);
$language = $_GET['language'];  // Language can be 'sanskrit', 'hindi', or 'english'

// Validate language input
$allowed_languages = ['sanskrit', 'hindi', 'english'];
if (!in_array($language, $allowed_languages)) {
    echo json_encode(["error" => "Invalid language selection"]);
    exit();
}

// Fetch the verse based on chapter, verse number, and language
$sql = "SELECT chapter_number, verse_number, $language AS translation FROM verses WHERE chapter_number = ? AND verse_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $chapter, $verse);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode($row, JSON_PRETTY_PRINT);
} else {
    echo json_encode(["error" => "Verse not found"]);
}
?>

