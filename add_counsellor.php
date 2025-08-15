<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "adaptive_mentor";
$port = 3307;

$conn = new mysqli($host, $user, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (
    isset($_POST['full_name']) && isset($_POST['rating']) && isset($_POST['subject']) &&
    isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])
) {
    $fullName = $conn->real_escape_string($_POST['full_name']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $rating = floatval($_POST['rating']);

    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $role = "teacher";

    // 1. Insert into users table
    $user_sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($user_sql) === TRUE) {
        $user_id = $conn->insert_id;

        // 2. Insert into counsellors table
        $counsellor_sql = "INSERT INTO counsellors (user_id, full_name, subject, rating)
                           VALUES ($user_id, '$fullName', '$subject', $rating)";
        if ($conn->query($counsellor_sql) === TRUE) {
            echo "Counsellor added successfully!";
        } else {
            echo "Error adding counsellor: " . $conn->error;
        }
    } else {
        echo "Error creating user: " . $conn->error;
    }
} else {
    echo "Missing data.";
}

$conn->close();
?>
