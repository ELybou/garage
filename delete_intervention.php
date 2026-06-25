<?php
require "auth.php";
require "config.php";

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
  header("Location: historique.php");
  exit;
}

$sql = "DELETE FROM interventions WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: historique.php");
exit;