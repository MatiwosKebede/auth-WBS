<?php
include "db.php";

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];

// Basic Reliability Check: Don't allow empty fields
if (empty($username) || empty($email) || empty($password)) {
    die("Please fill in all fields.");
}

// Secure hashing
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    header("Location: ../pages/login.html");
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
