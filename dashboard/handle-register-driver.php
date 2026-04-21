<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login/admin-login.php");
    exit();
}

// ✅ Connect to database
include '../includes/db.php';

// ✅ Retrieve form data
$name = $_POST['name'];
$username = $_POST['username'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$bus_number = $_POST['bus_number'];

// ✅ Step 1: Insert into `drivers` table
$insert_driver = "INSERT INTO drivers (name, username, password, phone) VALUES (?, ?, ?, ?)";
$stmt_driver = $conn->prepare($insert_driver);
$stmt_driver->bind_param("ssss", $name, $username, $password, $phone);

if ($stmt_driver->execute()) {
    $driver_id = $stmt_driver->insert_id;

    // ✅ Step 2: Insert into `buses` table with driver_id
    $insert_bus = "INSERT INTO buses (bus_number, driver_id) VALUES (?, ?)";
    $stmt_bus = $conn->prepare($insert_bus);
    $stmt_bus->bind_param("si", $bus_number, $driver_id);

    if ($stmt_bus->execute()) {
        echo "<script>alert('Driver and Bus registered successfully!'); window.location.href='../dashboard/admin-dashboard.php';</script>";
    } else {
        echo "<script>alert('Error registering bus.'); window.history.back();</script>";
    }

    $stmt_bus->close();
} else {
    echo "<script>alert('Error registering driver.'); window.history.back();</script>";
}

$stmt_driver->close();
$conn->close();
?>
