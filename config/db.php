<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fastfood_management";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
