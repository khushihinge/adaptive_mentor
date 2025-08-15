<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adaptive_mentor";
$port = 3307;

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM courses");
$courses = [];

while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

echo json_encode($courses);
$conn->close();
?>
