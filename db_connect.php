<?php
// Allow cross-origin requests from any domain
header("Access-Control-Allow-Origin: *");
// Allow specific HTTP methods
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
// Allow specific headers
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    http_response_code(200);
    exit();
}

// Your existing database connection and query code below...
?>

<?php
$host = '127.0.0.1:3307';  // Change if your database is hosted elsewhere
$username = "root";   // Your MySQL username
$password = "";       // Your MySQL password
$database = "bhagavad_gita";  // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
