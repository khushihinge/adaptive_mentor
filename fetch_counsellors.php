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

$sql = "SELECT * FROM counsellors";
$result = $conn->query($sql);

$counsellors = [];

while ($row = $result->fetch_assoc()) {
    $counsellors[] = $row;
}

echo json_encode($counsellors);

$conn->close();
?>
