<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adaptive_mentor";
$port= 3307;

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "success"; // send this exact word
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "No ID received.";
}

$conn->close();
?>
