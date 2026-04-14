<?php
include "db.php";
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($password == $user['password']) {
        $_SESSION['user'] = $user['username'];
        header("Location: ../pages/home.php");
    } else {
        echo "Wrong password";
    }
} else {
    echo "User not found";
}
?>
