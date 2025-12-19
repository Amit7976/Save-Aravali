<?php
header('Content-Type: text/html; charset=utf-8');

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
    echo "<div style='color: red; font-family: Arial; padding: 20px; border: 1px solid red; background: #ffeeee;'>";
    echo "<h3>❌ Database Connection Failed</h3>";
    echo "<p><strong>Error:</strong> " . $conn->connect_error . "</p>";
    echo "<p>Please check your <code>\$username</code>, <code>\$password</code>, and <code>\$dbname</code> in the PHP files.</p>";
    echo "</div>";
} else {
    echo "<div style='color: green; font-family: Arial; padding: 20px; border: 1px solid green; background: #eeffee;'>";
    echo "<h3>✅ Database Connection Successful</h3>";
    echo "<p>Connected to database: <strong>$dbname</strong></p>";
    echo "<p>Host: <strong>$servername</strong></p>";
    echo "</div>";
}

$conn->close();
