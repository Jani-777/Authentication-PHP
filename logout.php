<?php
session_start();

session_destroy();

setcookie('user_name', '', time() - 3600, '/');

if (isset($_COOKIE['user_name'])) {
    unset($_COOKIE['user_name']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - PHP Auth Demo</title>
    
</head>
<body>
    <div class="container">
        <div class="logout-icon">👋</div>
        <h1>Logged Out Successfully</h1>
        
        <p>You have been successfully logged out of your account.</p>
        
        <div class="info">
            <strong>What was cleared:</strong><br>
            ✓ Session destroyed<br>
            ✓ Cookie removed<br>
            ✓ All user data cleared
        </div>
        <br>
        <a href="form.php" class="btn">Return to Login</a>
</body>
</html>