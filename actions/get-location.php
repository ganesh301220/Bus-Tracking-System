<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

include '../includes/db.php';

if (!isset($_GET['bus_id'])) {
    echo json_encode(['error' => 'Missing bus ID']);
    exit;
}

$bus_id = $_GET['bus_id'];

$query = "SELECT b.bus_number, b.latitude, b.longitude, b.last_updated,
                 d.name AS driver_name, d.phone AS driver_phone
          FROM buses b
          LEFT JOIN drivers d ON b.driver_id = d.id
          WHERE b.id = '$bus_id'";
          
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo json_encode(['error' => 'Bus not found']);
    exit;
}

$data = mysqli_fetch_assoc($result);
echo json_encode($data);
?>
