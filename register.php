<?php
require 'Database.php';
require 'User.php';

$db   = (new Database())->connect();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user->register($_POST['username'], $_POST['password']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — SmartOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-box">
        <div class="auth-icon">📝</div>
        <h2>Create Account</h2>

        <form method="POST">
            <input type="text"     name="username" class="form-control" placeholder="Choose a username" required>
            <input type="password" name="password" class="form-control" placeholder="Choose a password" required>
            <button type="submit" class="btn-auth mt-2">Register</button>
        </form>

        <div class="auth-link">
            Already have an account? <a href="index.php">Login</a>
        </div>
    </div>
</div>
</body>
</html>
