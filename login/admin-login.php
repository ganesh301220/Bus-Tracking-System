<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login - Smart Bus Tracker</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      background: linear-gradient(120deg, #0f2027, #203a43, #2c5364);
      background-size: 400% 400%;
      animation: bgFlow 10s ease infinite;
      font-family: 'Segoe UI', sans-serif;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    @keyframes bgFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
      padding: 40px 30px;
      width: 100%;
      max-width: 400px;
      animation: fadeUp 1s ease forwards;
    }

    @keyframes fadeUp {
      0% { transform: translateY(30px); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
    }

    .login-card h3 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
    }

    .admin-icon {
      font-size: 48px;
      color: #ffd700;
      text-align: center;
      margin-bottom: 15px;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .form-control {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: #ccc;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-primary {
      font-weight: bold;
      border-radius: 10px;
      margin-top: 10px;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .forgot-link {
      display: block;
      margin-top: 5px;
      text-align: right;
      font-size: 14px;
      color: #ffffffcc;
      text-decoration: none;
      transition: color 0.2s;
    }

    .forgot-link:hover {
      color: #fff;
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      .login-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="admin-icon">
      <i class="bi bi-shield-lock-fill"></i>
    </div>
    <h3>Admin Login</h3>
    <form action="admin-auth.php" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter admin username" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

</body>
</html>
