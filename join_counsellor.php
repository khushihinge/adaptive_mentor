<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "adaptive_mentor"; 
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data using correct keys
$full_name = $_POST['mentor-name'];
$specialization = $_POST['mentor-specialization'];
$email = $_POST['mentor-email'];

// Insert into database
$sql = "INSERT INTO counsellor_requests (full_name, specialization, email) 
        VALUES ('$full_name', '$specialization', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "Thanks for joining us!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>