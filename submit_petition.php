<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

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

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    // Fallback to $_POST if not JSON
    $data = $_POST;
}

$name = $conn->real_escape_string($data['name'] ?? '');
$email = $conn->real_escape_string($data['email'] ?? '');
$phone = $conn->real_escape_string($data['phone'] ?? '');
$pincode = $conn->real_escape_string($data['pincode'] ?? '');
$message = $conn->real_escape_string($data['message'] ?? '');
$ip_address = $_SERVER['REMOTE_ADDR'];

if (empty($name) || empty($email)) {
    echo json_encode(["status" => "error", "message" => "Name and Email are required"]);
    exit();
}

$sql = "INSERT INTO signatures (name, email, phone, pincode, message, ip_address) VALUES ('$name', '$email', '$phone', '$pincode', '$message', '$ip_address')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Thank you for signing!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $sql . "<br>" . $conn->error]);
}

$conn->close();
