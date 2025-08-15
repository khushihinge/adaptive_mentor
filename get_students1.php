<?php
include 'db.php';

$sql = "SELECT * FROM student_progress";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="student-card">
                <h3>' . htmlspecialchars($row["student_name"]) . '</h3>
                <p class="student-info"><strong>Course:</strong> ' . htmlspecialchars($row["class_name"]) . '</p>
                <p class="student-info"><strong>Progress:</strong> ' . $row["progress_percentage"] . '%</p>
                <p class="student-info"><strong>Last Activity:</strong> ' . $row["last_activity"] . '</p>
                <p class="student-info"><strong>Remarks:</strong> ' . htmlspecialchars($row["remarks"]) . '</p>
              </div>';
    }
} else {
    echo "<p>No student profiles found.</p>";
}

$conn->close();
?>
