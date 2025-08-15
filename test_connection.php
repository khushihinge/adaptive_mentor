<?php
$servername = "localhost";
$username = "root";  // Default MySQL username for XAMPP
$password = "";      // Default password for MySQL in XAMPP (empty by default)
$database = "adaptive_mentor";  // Replace with your actual database name
$port = 3307;  // Port you specified

// Create connection
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection successful!";
}

$conn->close();
?>
