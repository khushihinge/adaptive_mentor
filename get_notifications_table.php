<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "adaptive_mentor";
$port = 3307;

// DB connection
$conn = new mysqli($host, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT student_name, subject, request_type, request_time FROM student_requests ORDER BY request_time DESC";
$result = $conn->query($sql);

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;

    if ($difference < 60) return "1 min ago";
    elseif ($difference < 3600) return floor($difference / 60) . " mins ago";
    elseif ($difference < 86400) return floor($difference / 3600) . " hour ago";
    else return floor($difference / 86400) . " days ago";
}
?>

<thead>
    <tr>
        <th>Student Name</th>
        <th>Subject</th>
        <th>Request Type</th>
        <th>Time</th>
    </tr>
</thead>
<tbody>
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row['student_name']) . "</td>
            <td>" . htmlspecialchars($row['subject']) . "</td>
            <td>" . htmlspecialchars($row['request_type']) . "</td>
            <td><span class='time-badge'>" . timeAgo($row['request_time']) . "</span></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No assistance requests found.</td></tr>";
}
$conn->close();
?>
</tbody>
