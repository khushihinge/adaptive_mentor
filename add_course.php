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

if (isset($_POST['course_name']) && isset($_POST['description']) && isset($_POST['mentor_count']) && isset($_POST['student_count'])) {
    $name = $conn->real_escape_string($_POST['course_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $mentor_count = intval($_POST['mentor_count']);
    $student_count = intval($_POST['student_count']);

    $sql = "INSERT INTO courses (course_name, description, mentor_count, student_count)
            VALUES ('$name', '$desc', $mentor_count, $student_count)";

    if ($conn->query($sql) === TRUE) {
        echo "Course added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Missing data.";
}

$conn->close();
?>
