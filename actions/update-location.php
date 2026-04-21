<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['driver_id'])) {
    echo "Unauthorized";
    exit();
}

$driver_id = $_SESSION['driver_id'];
$lat = $_POST['latitude'];
$lng = $_POST['longitude'];

if ($lat && $lng) {
    // Get the bus assigned to this driver
    $query = "SELECT id FROM buses WHERE driver_id = $driver_id LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $bus = mysqli_fetch_assoc($result);
        $bus_id = $bus['id'];

        // Update location
        $update = "UPDATE buses SET latitude='$lat', longitude='$lng', last_updated=NOW() WHERE id=$bus_id";
        mysqli_query($conn, $update);

        echo "Location Updated";
    } else {
        echo "No bus assigned to this driver.";
    }
} else {
    echo "Invalid coordinates.";
}
?>
