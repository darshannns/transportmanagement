<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Admin Login</h2>
<form method="POST" action="php/login.php">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
</body>
</html>
