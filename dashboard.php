<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header('Location: form.php');
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];

$cookieName = $_COOKIE['user_name'] ?? 'Not available';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PHP Auth Demo</title>
    
</head>
<body>
    <div class="container">
        <div class="success-badge">✓ Successfully Authenticated</div>
        
        <h1>Welcome!</h1>
        <p class="welcome-message">Hello, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>
        
        <div class="info-section">
            <h2>Session Data</h2>
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value"><?php echo htmlspecialchars($name); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($email); ?></span>
            </div>
        </div>
        
        <div class="info-section">
            <h2>Cookie Data</h2>
            <div class="info-item">
                <span class="info-label">User Name Cookie:</span>
                <span class="info-value"><?php echo htmlspecialchars($cookieName); ?></span>
            </div>
        </div>
        
        <div class="info-section" style="background-color: #e7f3ff;">
            <h2 style="color: #0066cc;">Authentication Status</h2>
            <p>✓ Session is active</p>
            <p>✓ You are authenticated and can access this page</p>
            <p>✓ If you refresh this page, you will remain logged in (session persists)</p>
        </div>
        
        <div class="button-group">
            <button class="btn btn-primary" onclick="location.reload()">Refresh Page</button>
            <form action="logout.php" method="POST">
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>