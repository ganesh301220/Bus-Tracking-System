<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['driver_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

// Get the driver ID
$driver_id = $_SESSION['driver_id'];

// Get the incoming data (lat, lng)
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['latitude']) || !isset($data['longitude'])) {
    http_response_code(400);
    echo json_encode(["error" => "Missing latitude or longitude"]);
    exit();
}

$latitude = $data['latitude'];
$longitude = $data['longitude'];
$time_now = date("Y-m-d H:i:s");

// Update the location of the bus assigned to this driver
$update = "
    UPDATE buses
    SET latitude = ?, longitude = ?, last_updated = ?
    WHERE driver_id = ?
";

$stmt = $conn->prepare($update);
$stmt->bind_param("ddsi", $latitude, $longitude, $time_now, $driver_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Location updated"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database error"]);
}

$stmt->close();
$conn->close();
?>
