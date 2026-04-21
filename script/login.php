<?php
include "db.php"; //
session_start(); //

$username = $_POST['username']; //
$password = $_POST['password']; //

// Using prepared statements for security
$stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    // Verify hashed password
    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username']; //
        header("Location: ../pages/home.php"); //
    } else {
        echo "Invalid credentials.";
    }
} else {
    echo "User not found.";
}
?>
