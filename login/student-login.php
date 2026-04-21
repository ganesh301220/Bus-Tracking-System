<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Parent / Student Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(-45deg, #2193b0, #6dd5ed, #8e44ad, #3498db);
      background-size: 400% 400%;
      animation: gradientBG 10s ease infinite;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }

    @keyframes gradientBG {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border: none;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      color: #fff;
      width: 100%;
      max-width: 400px;
    }

    h3 {
      font-weight: 700;
      margin-bottom: 25px;
    }

    .btn-custom {
      width: 100%;
      padding: 12px 20px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 10px;
      transition: all 0.3s ease;
      background-color: #ffc107;
      color: #000;
      border: none;
    }

    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: #eee;
    }

    .form-label {
      font-weight: 500;
    }

    .forgot-link {
      display: block;
      margin-top: 5px;
      margin-bottom: 20px;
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
  </style>
</head>
<body>
  <div class="card">
    <h3 class="text-center">Parent / Student Login</h3>
    <form action="student-auth.php" method="POST">
      <div class="mb-3">
        <label class="form-label">Student Name</label>
        <input type="text" name="student_name" class="form-control" placeholder="Enter student name" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Parent Contact</label>
        <input type="text" name="parent_contact" class="form-control" placeholder="Enter parent contact" required />
      </div>
      <button type="submit" class="btn btn-custom">Login</button>
    </form>
  </div>
</body>
</html>
