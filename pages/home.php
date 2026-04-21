<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../style.css">
    <title>Home</title>
</head>
<body>
    <div class="container welcome-card">
        <h2>Welcome!</h2>
        <p>You are logged in as:</p>
        <h1 style="color: #667eea; margin: 10px 0;"><?php echo htmlspecialchars($_SESSION['user']); ?></h1>
        <button class="logout-btn" onclick="location.href='../script/logout.php'">Sign Out</button>
    </div>
</body>
</html>
