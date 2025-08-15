<?php
include 'db.php';

// Total students
$query_students = "SELECT COUNT(*) AS total_students FROM students";
$result_students = mysqli_query($conn, $query_students);
$total_students = mysqli_fetch_assoc($result_students)['total_students'];

// Total courses
$query_courses = "SELECT COUNT(*) AS total_courses FROM courses";
$result_courses = mysqli_query($conn, $query_courses);
$total_courses = mysqli_fetch_assoc($result_courses)['total_courses'];

// Total counsellors
$query_counsellors = "SELECT COUNT(*) AS total_counsellors FROM counsellors";
$result_counsellors = mysqli_query($conn, $query_counsellors);
$total_counsellors = mysqli_fetch_assoc($result_counsellors)['total_counsellors'];

// Attendance rate
$query_attendance = "SELECT AVG(attendance) AS attendance_rate FROM students";
$result_attendance = mysqli_query($conn, $query_attendance);
$attendance_rate = round(mysqli_fetch_assoc($result_attendance)['attendance_rate']) . '%';

echo json_encode([
    'totalStudents' => $total_students,
    'totalCourses' => $total_courses,
    'totalCounsellors' => $total_counsellors,
    'attendanceRate' => $attendance_rate
]);
?>

