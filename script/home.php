<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="form"> <h2>Dashboard</h2>
        <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>!</p>
        <br>
        <button onclick="location.href='../script/logout.php'" style="background-color: #dc3545;">Logout</button>
    </div>
</body>
</html>
