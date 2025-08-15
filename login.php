<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ? AND role = ?");
    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        // Successful login
        if ($role === 'admin') {
            header("Location: admin.html");
        } elseif ($role === 'teacher') {
            header("Location: teacher.html");
        } elseif ($role === 'student') {
            header("Location: student.html");
        }
        exit();
    } else {
        // Failed login
        $_SESSION['error'] = "Incorrect username or password.";
        $_SESSION['prev_username'] = $username;
        header("Location: index.php");
        exit();
    }
}
?>

