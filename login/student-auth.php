<?php
session_start();
include '../includes/db.php';

$student_name = $_POST['student_name'];
$parent_contact = $_POST['parent_contact'];

$query = "SELECT * FROM students WHERE name='$student_name' AND parent_contact='$parent_contact'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $student = mysqli_fetch_assoc($result);
    $_SESSION['student_id'] = $student['id'];
    $_SESSION['student_name'] = $student['name'];
    $_SESSION['bus_id'] = $student['bus_id'];
    header("Location: ../dashboard/student-dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid student or parent details!'); window.location.href='student-login.php';</script>";
}
?>
