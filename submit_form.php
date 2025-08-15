<?php
$servername = "localhost";
$username = "root";
$password = ""; // use your password if it's set
$dbname = "adaptive_mentor";
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from form
$name = $_POST['name'];
$email = $_POST['email'];
$comment = $_POST['comment'];

// Insert into table
$sql = "INSERT INTO contact_messages (name, email, comment)
        VALUES ('$name', '$email', '$comment')";

if ($conn->query($sql) === TRUE) {
    echo "Thank you for contacting us!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
