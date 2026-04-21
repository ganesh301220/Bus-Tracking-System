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
  <title>Register Driver</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #c5cae9, #b2dfdb);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
    }

    .navbar {
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .form-card {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease-in-out;
    }

    .form-card:hover {
      transform: scale(1.02);
    }

    .form-title {
      font-weight: bold;
      color: #283593;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-label i {
      margin-right: 8px;
      color: #3949ab;
    }

    .form-control {
      border-radius: 12px;
      transition: 0.3s;
    }

    .form-control:focus {
      border-color: #1e88e5;
      box-shadow: 0 0 5px rgba(30, 136, 229, 0.5);
    }

    .btn-blue {
      background: linear-gradient(to right, #1e88e5, #3949ab);
      color: white;
      border: none;
      border-radius: 30px;
      padding: 10px 25px;
      transition: all 0.3s ease;
    }

    .btn-blue:hover {
      background: linear-gradient(to right, #3949ab, #1a237e);
      box-shadow: 0 5px 15px rgba(26, 35, 126, 0.4);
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
    <a class="navbar-brand fw-bold" href="#">🚌 Admin Panel</a>
    <div class="d-flex">
      <a href="../dashboard/admin-dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
      <a href="../actions/logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Card -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
  <div class="col-md-8 form-card">
    <h2 class="form-title">Register New Driver</h2>

    <form action="handle-register-driver.php" method="POST" class="needs-validation" novalidate>
      <!-- Driver Name -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-person-fill"></i>Driver Name</label>
        <input type="text" name="name" class="form-control" pattern="^[A-Za-z\s]+$" required placeholder="e.g. Rakesh Sharma">
        <div class="invalid-feedback">Name should only contain letters.</div>
      </div>

      <!-- Username -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-person-badge-fill"></i>Username</label>
        <input type="text" name="username" class="form-control" required placeholder="Unique username">
        <div class="invalid-feedback">Please enter a username.</div>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-lock-fill"></i>Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Create a password">
        <div class="invalid-feedback">Password is required.</div>
      </div>

      <!-- Phone Number -->
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-telephone-fill"></i>Phone Number</label>
        <input type="text" name="phone" class="form-control" pattern="^\d{10}$" required placeholder="10-digit mobile number">
        <div class="invalid-feedback">Enter a valid 10-digit number.</div>
      </div>

      <!-- Bus Number -->
      <div class="mb-4">
        <label class="form-label"><i class="bi bi-bus-front-fill"></i>Bus Number</label>
        <input type="text" name="bus_number" class="form-control" required placeholder="e.g. MH 12 AB 1234">
        <div class="invalid-feedback">Bus number is required.</div>
      </div>

      <!-- Submit Button -->
      <div class="text-center">
        <button type="submit" class="btn btn-blue px-4">🧑‍✈️ Register Driver</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap Validation Script -->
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
