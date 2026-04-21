<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login/admin-login.php");
    exit();
}
include '../includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAcMJ-6g9k0iokokeLH_M-adeKVOIu18b0"></script>
  <style>
    body {
      background: linear-gradient(to bottom right, #e6f0ff, #ffffff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: 0.3s ease;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .accordion-button {
      background-color: #f0f8ff;
      font-weight: 600;
    }

    .accordion-button:not(.collapsed) {
      background-color: #dbeafe;
      color: #1e40af;
    }

    .navbar {
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    #adminMap {
      transition: 0.5s ease;
      border: 2px solid #0d6efd;
    }

    .badge-driver {
      background-color: #0d6efd;
      color: white;
      font-size: 0.85rem;
      padding: 0.3em 0.6em;
      border-radius: 0.5rem;
    }

    .badge-bus {
      background-color: #198754;
      color: white;
      font-size: 0.85rem;
      padding: 0.3em 0.6em;
      border-radius: 0.5rem;
    }

    #liveStatus {
      font-weight: 600;
      color: #0d6efd;
      margin-top: 10px;
      font-size: 16px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fs-4" href="#">🎓 Admin Dashboard</a>
    <div class="d-flex">
      <a href="../actions/logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h2 class="text-center mb-4 text-primary">Welcome, Admin!</h2>

  <!-- Action Buttons -->
  <div class="row mb-4">
    <div class="col-md-6 text-center mb-2">
      <a href="register-driver.php" class="btn btn-primary btn-lg w-100 shadow">🧑‍✈️ Register Bus Driver</a>
    </div>
    <div class="col-md-6 text-center mb-2">
      <a href="register-student.php" class="btn btn-success btn-lg w-100 shadow">🎒 Register Student / Parent</a>
    </div>
  </div>

  <!-- Bus & Driver Overview -->
  <div class="card p-4 shadow-sm mb-4">
    <h4 class="mb-3">🚌 Driver & Bus Overview</h4>
    <div class="accordion" id="busAccordion">
      <?php
      $query = "
        SELECT buses.id AS bus_id, buses.bus_number,
               drivers.name AS driver_name, drivers.phone AS driver_phone
        FROM buses
        LEFT JOIN drivers ON buses.driver_id = drivers.id
      ";
      $buses = mysqli_query($conn, $query);
      $i = 0;

      while ($bus = mysqli_fetch_assoc($buses)) {
        $accordion_id = "collapse" . $i;
        $heading_id = "heading" . $i;
      ?>
      <div class="accordion-item">
        <h2 class="accordion-header" id="<?= $heading_id ?>">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $accordion_id ?>" aria-expanded="false" aria-controls="<?= $accordion_id ?>">
            <span class="badge badge-bus me-2">Bus <?= htmlspecialchars($bus['bus_number']) ?></span>
            <?php if ($bus['driver_name']): ?>
              <span class="badge badge-driver">Driver: <?= htmlspecialchars($bus['driver_name']) ?> (<?= htmlspecialchars($bus['driver_phone']) ?>)</span>
            <?php else: ?>
              <span class="text-muted ms-2">No driver assigned</span>
            <?php endif; ?>
          </button>
        </h2>
        <div id="<?= $accordion_id ?>" class="accordion-collapse collapse" aria-labelledby="<?= $heading_id ?>" data-bs-parent="#busAccordion">
          <div class="accordion-body">
            <h6 class="mb-2">👥 Students Assigned:</h6>
            <ul class="list-group">
              <?php
              $bus_id = $bus['bus_id'];
              $students = mysqli_query($conn, "SELECT * FROM students WHERE bus_id = $bus_id");
              if (mysqli_num_rows($students) > 0) {
                while ($student = mysqli_fetch_assoc($students)) {
                  echo "<li class='list-group-item'>" . htmlspecialchars($student['name']) . " (Parent: " . htmlspecialchars($student['parent_contact']) . ")</li>";
                }
              } else {
                echo "<li class='list-group-item text-muted'>No students assigned</li>";
              }
              ?>
            </ul>
          </div>
        </div>
      </div>
      <?php $i++; } ?>
    </div>
  </div>

  <!-- Live Map -->
  <div class="card p-4 shadow-sm">
    <h4>🗺️ Live Bus Locations</h4>
    <div id="liveStatus">Checking location status...</div>
    <div id="adminMap" style="height: 500px; width: 100%; border-radius: 15px;"></div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let adminMap;
  let markers = [];

  function initAdminMap() {
    adminMap = new google.maps.Map(document.getElementById("adminMap"), {
      zoom: 13,
      center: { lat: 18.5204, lng: 73.8567 }
    });

    loadBusLocations();
    setInterval(loadBusLocations, 5000); // Refresh every 5 seconds
  }

  function loadBusLocations() {
    fetch("../actions/get-all-bus-locations.php")
      .then(response => response.json())
      .then(data => {
        // Clear existing markers
        markers.forEach(marker => marker.setMap(null));
        markers = [];

        let activeLocations = 0;

        data.forEach(bus => {
          if (!bus.latitude || !bus.longitude) return;

          const lat = parseFloat(bus.latitude);
          const lng = parseFloat(bus.longitude);
          const position = { lat, lng };

          const updatedTime = new Date(bus.last_updated);
          const now = new Date();
          const minutesAgo = Math.floor((now - updatedTime) / 60000);
          const isActive = minutesAgo <= 2;

          if (isActive) activeLocations++;

          const marker = new google.maps.Marker({
            position,
            map: adminMap,
            icon: isActive
              ? "http://maps.google.com/mapfiles/ms/icons/green-dot.png"
              : "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
            title: `Bus ${bus.bus_number}`
          });

          const infoWindowContent = `
            <div style="font-size:14px;">
              <strong>Bus Number:</strong> ${bus.bus_number}<br>
              <strong>Driver:</strong> ${bus.driver_name}<br>
              <strong>Phone:</strong> ${bus.driver_phone}<br>
              <strong>Status:</strong>
              <span style="color:${isActive ? 'green' : 'red'};">
                ${isActive ? `Active (${minutesAgo} min ago)` : 'Inactive'}
              </span><br>
              <strong>Last Updated:</strong> ${updatedTime.toLocaleString()}
            </div>
          `;

          const infoWindow = new google.maps.InfoWindow({
            content: infoWindowContent
          });

          marker.addListener("click", () => {
            infoWindow.open(adminMap, marker);
          });

          markers.push(marker);
        });

        const statusText = document.getElementById("liveStatus");
        if (activeLocations > 0) {
          statusText.innerText = "✅ Live location is currently available.";
          statusText.style.color = "green";
        } else {
          statusText.innerText = "❌ Live location is currently unavailable.";
          statusText.style.color = "red";
        }
      })
      .catch(error => {
        console.error("Fetch Error:", error);
        document.getElementById("liveStatus").innerText = "❌ Unable to fetch location data.";
        document.getElementById("liveStatus").style.color = "red";
      });
  }

  window.onload = initAdminMap;
</script>

</body>
</html>
