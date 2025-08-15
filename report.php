<?php
session_start();
include 'db.php';


if (!isset($_SESSION['user_id'])) {
    die("User not logged in. Please <a href='index.html'>login</a>.");
}

$user_id = $_SESSION['user_id'];

// Now run the query safely
$sql = "SELECT s.*, c.title AS course_name 
        FROM students s 
        JOIN courses c ON s.course_id = c.id 
        WHERE s.user_id = $user_id";

$result = $conn->query($sql);

if (!$result) {
    die("Error in SQL query: " . $conn->error);
}

$student = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Detailed Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 2rem;
        }
        .report-card {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .report-card h2 {
            text-align: center;
            color: #0e1156;
        }
        .report-item {
            margin: 1rem 0;
            font-size: 1.1rem;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>

<div class="report-card">
    <h2>Student Detailed Report</h2>
    <div class="report-item"><span class="label">Full Name:</span> <?php echo $student['full_name']; ?></div>
        <div class="report-item"><span class="label">Progress:</span> <?php echo $student['progress']; ?>%</div>
    <div class="report-item"><span class="label">Attendance:</span> <?php echo $student['attendance']; ?>%</div>
    <div class="report-item"><span class="label">Learning Style:</span> <?php echo $student['learning_style']; ?></div>
</div>

</body>
</html>
