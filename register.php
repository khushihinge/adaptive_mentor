<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "adaptive_mentor"; // or whatever you named your DB
$port = 3307; // Add your custom port here

// Create connection with port
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from form
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$program = $_POST['program'];
$learner = $_POST['learner'];

// Insert data
$sql = "INSERT INTO register (fname, lname, email, program, learner)
        VALUES ('$fname', '$lname', '$email', '$program', '$learner')";

if ($conn->query($sql) === TRUE) {
    echo "🎉 Registration successful!";
} else {
    echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
