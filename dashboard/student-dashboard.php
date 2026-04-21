<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../login/student-login.php");
    exit();
}
include '../includes/db.php';

$bus_id = $_SESSION['bus_id'];
$query = "SELECT b.bus_number, d.name as driver_name, d.phone, d.id as driver_id
          FROM buses b JOIN drivers d ON b.driver_id = d.id
          WHERE b.id = '$bus_id'";
$info = mysqli_fetch_assoc(mysqli_query($conn, $query));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard - Smart Bus Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAcMJ-6g9k0iokokeLH_M-adeKVOIu18b0"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e1f5fe, #ede7f6);
      min-height: 100vh;
      padding-bottom: 50px;
    }

    .welcome-box {
      background: linear-gradient(to right, #7b1fa2, #512da8);
      color: white;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(123, 31, 162, 0.3);
    }

    .card {
      border-radius: 20px;
      background: #ffffff;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      padding: 30px;
      margin-bottom: 30px;
      transition: transform 0.3s ease-in-out;
    }

    .card:hover {
      transform: scale(1.01);
    }

    #map {
      height: 400px;
      width: 100%;
      border-radius: 15px;
      border: 2px solid #cfd8dc;
    }

    .section-title {
      font-weight: bold;
      font-size: 20px;
      color: #6a1b9a;
      margin-bottom: 20px;
    }

    .info-label {
      font-weight: 600;
      color: #555;
    }

    .value-text {
      font-weight: 500;
      color: #333;
    }

    .footer {
      text-align: center;
      color: #888;
      font-size: 14px;
      padding-top: 20px;
    }

    @media (max-width: 576px) {
      .section-title {
        font-size: 18px;
      }
    }

    .no-location {
      font-size: 16px;
      font-weight: 500;
      color: #b71c1c;
      text-align: center;
      padding: 20px;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="welcome-box mb-4">
    <h3>🎓 Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h3>
    <p class="mb-0">Track your school bus in real-time</p>
  </div>

  <div class="card">
    <h5 class="section-title">🚌 Bus & Driver Info</h5>
    <p><span class="info-label">Bus Number:</span> <span class="value-text"><?php echo htmlspecialchars($info['bus_number']); ?></span></p>
    <p><span class="info-label">Driver Name:</span> <span class="value-text"><?php echo htmlspecialchars($info['driver_name']); ?></span></p>
    <p><span class="info-label">Driver Phone:</span> <span class="value-text"><?php echo htmlspecialchars($info['phone']); ?></span></p>
  </div>

  <div class="card">
    <h5 class="section-title">📍 Live Location</h5>
    <div id="map"></div>
    <div id="no-location-msg" class="no-location" style="display: none;">Live location is currently unavailable.</div>
  </div>

  <div class="footer">© <?php echo date("Y"); ?> Smart Bus Tracker. All rights reserved.</div>
</div>

<!-- Scripts -->
<script>
  let map, marker, infoWindow;

  function initMap() {
    const defaultCenter = { lat: 18.5204, lng: 73.8567 };
    map = new google.maps.Map(document.getElementById("map"), {
      zoom: 15,
      center: defaultCenter,
      styles: [
        {
          featureType: "poi.school",
          stylers: [{ visibility: "on" }]
        },
        {
          featureType: "road",
          stylers: [{ color: "#e0f7fa" }]
        }
      ]
    });

    marker = new google.maps.Marker({
      map: map,
      title: "Bus Location",
      icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
    });

    infoWindow = new google.maps.InfoWindow();
    fetchLocation();
    setInterval(fetchLocation, 5000);
  }

  function fetchLocation() {
    fetch("../actions/get-location.php?bus_id=<?php echo $bus_id; ?>")
      .then(res => res.json())
      .then(data => {
        if (data.error || !data.latitude || !data.longitude) {
          console.warn("Location not available or error:", data);
          document.getElementById("no-location-msg").style.display = "block";
          return;
        }

        document.getElementById("no-location-msg").style.display = "none";

        const pos = {
          lat: parseFloat(data.latitude),
          lng: parseFloat(data.longitude)
        };

        marker.setPosition(pos);
        map.setCenter(pos);

        const updatedTime = new Date(data.last_updated);
        const now = new Date();
        const minutesAgo = Math.floor((now - updatedTime) / (1000 * 60));
        const isActive = minutesAgo <= 2;

        marker.setIcon(
          isActive
            ? "http://maps.google.com/mapfiles/ms/icons/green-dot.png"
            : "http://maps.google.com/mapfiles/ms/icons/red-dot.png"
        );

        infoWindow.setContent(`
          <div style="font-size:14px;">
            <strong>Bus Number:</strong> ${data.bus_number}<br>
            <strong>Driver:</strong> ${data.driver_name}<br>
            <strong>Phone:</strong> ${data.driver_phone}<br>
            <strong>Status:</strong> 
              <span style="color:${isActive ? 'green' : 'red'};">
                ${isActive ? 'Active (' + minutesAgo + ' min ago)' : 'Inactive'}
              </span><br>
            <strong>Last Updated:</strong> ${updatedTime.toLocaleString()}
          </div>
        `);
        infoWindow.open(map, marker);
      })
      .catch(err => {
        console.error("Fetch error:", err);
        document.getElementById("no-location-msg").style.display = "block";
      });
  }

  window.onload = initMap;
</script>
</body>
</html>
