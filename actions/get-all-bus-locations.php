<?php
include '../includes/db.php';

$query = "
  SELECT buses.id, buses.bus_number, buses.latitude, buses.longitude, buses.last_updated,
         drivers.name AS driver_name, drivers.phone AS driver_phone
  FROM buses
  LEFT JOIN drivers ON buses.driver_id = drivers.id
";
$result = mysqli_query($conn, $query);

$buses = [];

while ($row = mysqli_fetch_assoc($result)) {
    $buses[] = $row;
}

header('Content-Type: application/json');
echo json_encode($buses);
?>
