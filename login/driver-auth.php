<?php
session_start();
include '../includes/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM drivers WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $driver = mysqli_fetch_assoc($result);
    $_SESSION['driver_id'] = $driver['id'];
    $_SESSION['driver_name'] = $driver['name'];
    header("Location: ../dashboard/driver-dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid driver credentials!'); window.location.href='driver-login.php';</script>";
}
?>
