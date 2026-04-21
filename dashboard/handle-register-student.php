<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login/admin-login.php");
    exit();
}

// ✅ Connect to database
include '../includes/db.php';

// ✅ Get form inputs
$student_name = $_POST['student_name'];
$parent_contact = $_POST['parent_contact'];
$bus_id = $_POST['bus_id'];

// ✅ Insert student using prepared statement
$insert_student = "INSERT INTO students (name, parent_contact, bus_id) VALUES (?, ?, ?)";
$stmt = $conn->prepare($insert_student);
$stmt->bind_param("ssi", $student_name, $parent_contact, $bus_id);

if ($stmt->execute()) {
    echo "<script>alert('Student registered successfully!'); window.location.href='../dashboard/admin-dashboard.php';</script>";
} else {
    echo "<script>alert('Error registering student: " . $stmt->error . "'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
