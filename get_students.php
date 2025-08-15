<?php
include 'db.php';

$sql = "SELECT id, full_name, course_id, learning_style, progress, attendance FROM students";
$result = $conn->query($sql);

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
?>
