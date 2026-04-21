<?php
session_start();
if (!isset($_SESSION['driver_id'])) {
    header("Location: ../login/driver-login.php");
    exit();
}
include '../includes/db.php';

$driver_id = $_SESSION['driver_id'];
$query = "SELECT * FROM students WHERE bus_id = (SELECT id FROM buses WHERE driver_id = '$driver_id')";
$students = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Driver Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #dcedc8, #fce4ec);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
    }

    .navbar {
      background-color: #2e7d32;
    }

    .navbar-brand {
      color: #fff;
      font-weight: bold;
      font-size: 20px;
    }

    .navbar-brand:hover {
      color: #c8e6c9;
    }

    .dashboard-container {
      padding-top: 40px;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      padding: 30px;
      transition: 0.3s;
    }

    .glass-card:hover {
      transform: scale(1.01);
    }

    h3 {
      font-weight: 700;
      color: #2e7d32;
    }

    .section-title {
      font-weight: 600;
      font-size: 20px;
      color: #1565c0;
      margin-bottom: 15px;
    }

    .list-group-item {
      border: none;
      border-radius: 8px;
      background-color: #f1f8e9;
      margin-bottom: 5px;
      font-weight: 500;
    }

    .btn-share {
      background: linear-gradient(to right, #43a047, #2e7d32);
      color: white;
      font-weight: bold;
      border-radius: 30px;
      padding: 10px 25px;
      transition: 0.3s;
    }

    .btn-share:hover {
      background: linear-gradient(to right, #2e7d32, #1b5e20);
      box-shadow: 0 4px 10px rgba(76, 175, 80, 0.4);
    }

    #status {
      font-size: 15px;
      font-style: italic;
      color: #2e7d32;
      margin-top: 10px;
    }

    @media (max-width: 576px) {
      h3 {
        font-size: 24px;
      }

      .glass-card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">🚌 Driver Dashboard</a>
  </div>
</nav>

<!-- Main Content -->
<div class="container dashboard-container">
  <h3 class="text-center mb-5">Welcome, <?php echo htmlspecialchars($_SESSION['driver_name']); ?> 👋</h3>

  <div class="row justify-content-center">
    <!-- Student List -->
    <div class="col-md-6 mb-4">
      <div class="glass-card">
        <h5 class="section-title"><i class="bi bi-people-fill"></i> Students Assigned</h5>
        <ul class="list-group">
          <?php if (mysqli_num_rows($students) > 0): ?>
            <?php while ($student = mysqli_fetch_assoc($students)) : ?>
              <li class="list-group-item">
                <i class="bi bi-person-fill"></i> <?= htmlspecialchars($student['name']); ?>
              </li>
            <?php endwhile; ?>
          <?php else: ?>
            <li class="list-group-item text-muted">No students assigned to this bus.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <!-- Location Sharing Section -->
    <div class="col-md-6 mb-4">
      <div class="glass-card text-center">
        <h5 class="section-title"><i class="bi bi-geo-alt-fill"></i> Share Location</h5>
        <button class="btn btn-share" id="shareBtn" onclick="startSharing()">📡 Start Sharing</button>
        <p id="status">Location not yet shared.</p>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript -->
<script>
  let sharing = false;

  function startSharing() {
    if (sharing) return;

    sharing = true;
    document.getElementById("status").innerText = "⏳ Sharing started...";
    updateDriverLocation();
    setInterval(updateDriverLocation, 5000);
  }

  function updateDriverLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;

          fetch("../actions/update-location.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `latitude=${lat}&longitude=${lng}`
          })
          .then(res => res.text())
          .then(data => {
            document.getElementById("status").innerText = "✅ Location updated!";
          })
          .catch(() => {
            document.getElementById("status").innerText = "⚠️ Error updating location.";
          });
        },
        (error) => {
          document.getElementById("status").innerText = "❌ Unable to access location.";
          console.error(error);
        }
      );
    } else {
      alert("Geolocation is not supported by this browser.");
    }
  }
</script>

</body>
</html>
