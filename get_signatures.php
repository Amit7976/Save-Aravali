<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Database configuration
// Database configuration
$servername = "localhost"; // Port 3306 default hota hai, hataya gaya
$username = "u906494228_freearavali"; // Change this
$password = "freeAravali@12"; // Change this
$dbname = "u906494228_freearavali"; // Change this
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Get total count
$countSql = "SELECT COUNT(*) as total FROM signatures";
$countResult = $conn->query($countSql);
$totalSignatures = 0;
if ($countResult->num_rows > 0) {
    $row = $countResult->fetch_assoc();
    $totalSignatures = $row['total'];
}

// Get recent signatures
$recentSql = "
  SELECT name, message, created_at 
  FROM signatures 
  WHERE message IS NOT NULL 
    AND TRIM(message) != ''
  ORDER BY created_at DESC 
  LIMIT 5
";

$recentResult = $conn->query($recentSql);
$recentSignatures = [];

if ($recentResult->num_rows > 0) {
    while ($row = $recentResult->fetch_assoc()) {
        $recentSignatures[] = $row;
    }
}

echo json_encode([
    "status" => "success",
    "total_signatures" => $totalSignatures,
    "recent_signatures" => $recentSignatures
]);

$conn->close();
