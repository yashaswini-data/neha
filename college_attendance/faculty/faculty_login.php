<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Login | College Attendance Management System</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #1e3c72, #2a5298);
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-wrapper {
      background-color: #ffffff;
      padding: 40px 45px;
      border-radius: 12px;
      width: 420px;
      box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
      text-align: center;
    }

    .login-wrapper h2 {
      color: #2a5298;
      margin-bottom: 25px;
      font-size: 26px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .login-wrapper input[type="text"],
    .login-wrapper input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      margin: 10px 0 20px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
      outline: none;
      transition: all 0.3s ease;
    }

    .login-wrapper input[type="text"]:focus,
    .login-wrapper input[type="password"]:focus {
      border-color: #2a5298;
      box-shadow: 0 0 6px rgba(42, 82, 152, 0.3);
    }

    .login-wrapper button {
      width: 100%;
      background-color: #2a5298;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 10px;
    }

    .login-wrapper button:hover {
      background-color: #1e3c72;
      transform: translateY(-1px);
    }

    .back-link {
      display: inline-block;
      text-decoration: none;
      color: #2a5298;
      font-weight: 600;
      margin-top: 10px;
      font-size: 15px;
    }

    .back-link:hover {
      color: #1e3c72;
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <h2>Faculty Login</h2>
    <form action="process_login.php" method="POST">
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
    </form>
    <a href="../index.php" class="back-link">← Back to Home</a>
  </div>
</body>
</html>
