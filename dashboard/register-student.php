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
  <title>Register Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #c8e6c9, #e1bee7);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
    }

    .navbar {
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .form-card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease-in-out;
    }

    .form-card:hover {
      transform: scale(1.02);
    }

    .form-title {
      font-weight: bold;
      color: #4a148c;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-label i {
      margin-right: 8px;
      color: #6a1b9a;
    }

    .form-control, .form-select {
      border-radius: 10px;
      transition: 0.3s;
    }

    .form-control:focus, .form-select:focus {
      border-color: #8e24aa;
      box-shadow: 0 0 5px rgba(142, 36, 170, 0.5);
    }

    .btn-purple {
      background: linear-gradient(to right, #8e24aa, #6a1b9a);
      color: white;
      border: none;
      border-radius: 30px;
      padding: 10px 25px;
      transition: all 0.3s ease;
    }

    .btn-purple:hover {
      background: linear-gradient(to right, #6a1b9a, #4a148c);
      box-shadow: 0 5px 15px rgba(106, 27, 154, 0.4);
    }

    .invalid-feedback {
      font-size: 0.875rem;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">📘 Admin Panel</a>
    <div class="d-flex">
      <a href="../dashboard/admin-dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
      <a href="../actions/logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Card -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
  <div class="col-md-8 form-card">
    <h2 class="form-title">Register New Student</h2>

    <form action="handle-register-student.php" method="POST" class="needs-validation" novalidate>
      <!-- Student Name -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-person-fill"></i>Student Name</label>
        <input type="text" name="student_name" class="form-control" pattern="^[A-Za-z\s]+$" required placeholder="e.g. Aryan Mehta">
        <div class="invalid-feedback">Please enter a valid name (letters only).</div>
      </div>

      <!-- Parent Contact -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-telephone-fill"></i>Parent Contact</label>
        <input type="text" name="parent_contact" class="form-control" pattern="^\d{10}$" required placeholder="10-digit mobile number">
        <div class="invalid-feedback">Enter a valid 10-digit phone number.</div>
      </div>

      <!-- Select Bus -->
      <div class="mb-4">
        <label class="form-label"><i class="bi bi-bus-front-fill"></i>Select Bus</label>
        <select name="bus_id" class="form-select" required>
          <option value="">-- Choose Bus --</option>
          <?php
            $result = mysqli_query($conn, "SELECT * FROM buses");
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<option value='{$row['id']}'>{$row['bus_number']}</option>";
            }
          ?>
        </select>
        <div class="invalid-feedback">Please select a bus.</div>
      </div>

      <!-- Submit -->
      <div class="text-center">
        <button type="submit" class="btn btn-purple px-4">🎓 Register Student</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap JS & Validation -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
      form.addEventListener('submit', e => {
        if (!form.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
        }
        form.classList.add('was-validated');
      });
    });
  })();
</script>
</body>
</html>
