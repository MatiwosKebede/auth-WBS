<?php
include "db.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users VALUES (NULL, '$username', '$email', '$password')";

$conn->query($sql);

header("Location: ../pages/login.html");
?>
