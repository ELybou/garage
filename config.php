<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "garage_premium";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("DB Connection Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");