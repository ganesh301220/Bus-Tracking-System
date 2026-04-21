<?php
session_start();
include '../includes/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $_SESSION['admin'] = $username;
    header("Location: ../dashboard/admin-dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid admin credentials!'); window.location.href='admin-login.php';</script>";
}
?>
