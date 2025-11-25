<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-container">
    <div class="login-box">
        <h2>Student Login</h2>
        <form action="process_student_login.php" method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
        <br>
        <a href="../index.php" class="btn">Back to Home</a>
    </div>
</body>
</html>
