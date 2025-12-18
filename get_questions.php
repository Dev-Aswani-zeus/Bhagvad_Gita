<?php
header("Content-Type: application/json");
include 'db_connect.php'; // Include database connection file

if (isset($_GET['chapter'])) {
    $chapter = intval($_GET['chapter']);
    $sql = "SELECT id, question, option_a, option_b, option_c, option_d , correct_option FROM quiz_questions WHERE chapter_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $chapter);
    $stmt->execute();
    $result = $stmt->get_result();

    $questions = [];
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($questions, JSON_PRETTY_PRINT);
} else {
    echo json_encode(["error" => "Chapter number is required"]);
}
?>
