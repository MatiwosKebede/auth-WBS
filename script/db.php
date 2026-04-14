<?php
$conn = new mysqli("localhost", "root", "", "auth");

if ($conn->connect_error) {
    die("DB error");
}
?>
