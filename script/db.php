<?php
// Standard database connection
$host = "localhost";
$user = "root";
$pass = "7Skyg@d@@"; 
$dbname = "auth";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); //
}
?>
